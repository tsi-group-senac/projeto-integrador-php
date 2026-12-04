<?php

declare(strict_types=1);

final class Destination
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findActiveById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, description, image_path
             FROM destinations
             WHERE id = :id AND is_active = TRUE
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $destination = $statement->fetch();

        return $destination === false ? null : $destination;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, description, image_path, is_active
             FROM destinations
             WHERE id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $destination = $statement->fetch();

        return $destination === false ? null : $destination;
    }

    public function findByNameInsensitive(string $name): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, description, image_path, is_active
             FROM destinations
             WHERE LOWER(name) = LOWER(:name)
             ORDER BY is_active DESC, id ASC
             LIMIT 1'
        );
        $statement->execute(['name' => $name]);
        $destination = $statement->fetch();

        return $destination === false ? null : $destination;
    }

    /**
     * @return list<array{id: int|string, name: string}>
     */
    public function listActive(): array
    {
        $statement = $this->pdo->query(
            'SELECT id, name
             FROM destinations
             WHERE is_active = TRUE
             ORDER BY name ASC, id ASC'
        );

        return $statement->fetchAll();
    }

    /**
     * @param array{name: string, description: string, image_path: ?string, is_active: bool} $data
     */
    public function create(array $data): array
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO destinations (name, description, image_path, is_active)
             VALUES (:name, :description, :image_path, :is_active)'
        );
        $statement->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'image_path' => $data['image_path'],
            'is_active' => $data['is_active'] ? 1 : 0,
        ]);

        $created = $this->findById((int) $this->pdo->lastInsertId());

        if ($created === null) {
            throw new RuntimeException('Destino criado, mas não pôde ser recarregado.');
        }

        return $created;
    }

    public function reactivate(int $id): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE destinations SET is_active = TRUE WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    /**
     * Destino ativo por nome (case-insensitive) ou slug derivado do nome.
     */
    public function findActiveByNameOrSlug(string $nameOrSlug): ?array
    {
        $needle = mb_strtolower(trim($nameOrSlug));
        if ($needle === '') {
            return null;
        }

        $byName = $this->findByNameInsensitive($needle);
        if ($byName !== null && (int) $byName['is_active'] === 1) {
            return $byName;
        }

        $statement = $this->pdo->query(
            'SELECT id, name, description, image_path, is_active
             FROM destinations
             WHERE is_active = TRUE
             ORDER BY name ASC, id ASC'
        );

        foreach ($statement->fetchAll() as $row) {
            $name = (string) $row['name'];
            $slug = mb_strtolower(trim($name));
            $slug = preg_replace('/[^a-z0-9]+/u', '-', $slug) ?? '';
            $slug = trim($slug, '-');
            if ($slug === $needle || mb_strtolower($name) === $needle) {
                return $row;
            }
        }

        return null;
    }
}
