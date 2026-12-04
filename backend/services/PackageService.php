<?php

declare(strict_types=1);

final class PackageService
{
    public function __construct(
        private readonly Package $packages,
        private readonly Destination $destinations,
        private readonly Purchase $purchases,
    ) {
    }

    public function listActive(): array
    {
        return $this->packages->findActiveWithDestinations();
    }

    public function listAll(): array
    {
        return $this->packages->findAllWithDestinations();
    }

    /**
     * Cards do mosaico (home/tours): destinos com pacote em destaque.
     *
     * @return list<array{slug: string, city: string, country: string, image: string, class: string}>
     */
    public function listFeaturedForMosaic(): array
    {
        /** @var array<string, array{slug: string, city: string, country: string, image: string}> $catalog */
        $catalog = require dirname(__DIR__) . '/data/destinations-catalog.php';
        $byCity = [];
        foreach ($catalog as $entry) {
            $byCity[mb_strtolower((string) $entry['city'])] = $entry;
        }

        $layoutClasses = [
            'h-full min-h-[335px]',
            'h-full min-h-[335px]',
            'min-h-[218px]',
            'min-h-[218px]',
            'min-h-[218px]',
            'min-h-[335px]',
            'min-h-[335px]',
        ];

        $items = [];
        foreach ($this->packages->findFeaturedDestinations() as $index => $row) {
            $name = (string) $row['name'];
            $entry = $byCity[mb_strtolower($name)] ?? null;
            $imagePath = trim((string) ($row['image_path'] ?? ''));
            if ($imagePath === '' && $entry !== null) {
                $imagePath = (string) $entry['image'];
            }

            $slug = $entry['slug'] ?? $this->slugify($name);
            $items[] = [
                'slug' => $slug,
                'city' => $entry['city'] ?? $name,
                'country' => $entry['country'] ?? '',
                'image' => $imagePath,
                'class' => $layoutClasses[$index] ?? 'min-h-[218px]',
            ];
        }

        return $items;
    }

    public function findById(int $id): array
    {
        $package = $this->packages->findById($id);

        if ($package === null) {
            throw new RuntimeException('Pacote não encontrado.', 404);
        }

        return $package;
    }

    public function findActiveById(int $id): array
    {
        $package = $this->packages->findActiveById($id);

        if ($package === null) {
            throw new RuntimeException('Pacote não encontrado.', 404);
        }

        return $package;
    }

    /**
     * @param array<string, mixed> $input
     * @return array{package: array, errors: array<string, string>}
     */
    public function validateInput(array $input): array
    {
        $errors = [];

        $destinationName = trim((string) ($input['destination_name'] ?? ''));
        if ($destinationName === '' && isset($input['destination_id'])) {
            $legacyId = filter_var($input['destination_id'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);
            if ($legacyId !== false && $legacyId !== null) {
                $legacy = $this->destinations->findById((int) $legacyId);
                if ($legacy !== null) {
                    $destinationName = (string) $legacy['name'];
                }
            }
        }

        $title = trim((string) ($input['title'] ?? ''));
        $summary = trim((string) ($input['summary'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $durationDays = filter_var($input['duration_days'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 365],
        ]);
        $priceRaw = str_replace(',', '.', trim((string) ($input['price'] ?? '')));
        $isActive = isset($input['is_active']) && (string) $input['is_active'] === '1';
        $isFeatured = isset($input['is_featured']) && (string) $input['is_featured'] === '1';

        if (mb_strlen($destinationName) < 2 || mb_strlen($destinationName) > 120) {
            $errors['destination_name'] = 'Informe a cidade/destino entre 2 e 120 caracteres.';
        }

        if (mb_strlen($title) < 3 || mb_strlen($title) > 160) {
            $errors['title'] = 'Informe um título entre 3 e 160 caracteres.';
        }

        if ($summary === '' || mb_strlen($summary) > 255) {
            $errors['summary'] = 'Informe um resumo de até 255 caracteres.';
        }

        if ($description === '') {
            $errors['description'] = 'Informe a descrição do roteiro.';
        }

        if ($durationDays === false || $durationDays === null) {
            $errors['duration_days'] = 'Informe a duração entre 1 e 365 dias.';
        }

        if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw < 0) {
            $errors['price'] = 'Informe um preço zero ou positivo.';
        }

        $package = [
            'destination_name' => $destinationName,
            'title' => $title,
            'summary' => $summary,
            'description' => $description,
            'duration_days' => $durationDays === false ? 0 : (int) $durationDays,
            'price' => is_numeric($priceRaw) ? number_format((float) $priceRaw, 2, '.', '') : '0.00',
            'is_active' => $isActive,
            'is_featured' => $isFeatured,
        ];

        return ['package' => $package, 'errors' => $errors];
    }

    public function create(array $input, int $actorId): array
    {
        unset($actorId);
        $validated = $this->validateInput($input);

        if ($validated['errors'] !== []) {
            throw new InvalidArgumentException(json_encode($validated['errors'], JSON_UNESCAPED_UNICODE));
        }

        $payload = $this->withResolvedDestination($validated['package']);

        return $this->packages->create($payload);
    }

    public function update(int $id, array $input, int $actorId): array
    {
        unset($actorId);
        $this->findById($id);
        $validated = $this->validateInput($input);

        if ($validated['errors'] !== []) {
            throw new InvalidArgumentException(json_encode($validated['errors'], JSON_UNESCAPED_UNICODE));
        }

        $payload = $this->withResolvedDestination($validated['package']);

        return $this->packages->update($id, $payload);
    }

    public function delete(int $id, int $actorId): void
    {
        unset($actorId);
        $this->findById($id);

        if ($this->purchases->countByPackage($id) > 0) {
            $this->packages->deactivate($id);

            return;
        }

        try {
            $this->packages->hardDelete($id);
        } catch (PDOException $exception) {
            error_log('Falha ao excluir pacote, desativando: ' . $exception->getMessage());
            $this->packages->deactivate($id);
        }
    }

    /**
     * @param array<string, mixed> $package
     * @return array<string, mixed>
     */
    private function withResolvedDestination(array $package): array
    {
        $name = (string) $package['destination_name'];
        $summary = (string) $package['summary'];
        unset($package['destination_name']);

        $existing = $this->destinations->findByNameInsensitive($name);
        if ($existing !== null) {
            $destinationId = (int) $existing['id'];
            if ((int) $existing['is_active'] !== 1) {
                $this->destinations->reactivate($destinationId);
            }
            $package['destination_id'] = $destinationId;

            return $package;
        }

        $created = $this->destinations->create([
            'name' => $name,
            'description' => $summary !== '' ? $summary : $name,
            'image_path' => null,
            'is_active' => true,
        ]);
        $package['destination_id'] = (int) $created['id'];

        return $package;
    }

    public function slugify(string $name): string
    {
        $slug = mb_strtolower(trim($name));
        $map = [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ü' => 'u',
            'ç' => 'c',
        ];
        $slug = strtr($slug, $map);
        $slug = preg_replace('/[^a-z0-9]+/u', '-', $slug) ?? '';

        return trim($slug, '-') ?: 'destino';
    }
}
