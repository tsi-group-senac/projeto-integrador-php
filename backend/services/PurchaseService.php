<?php

declare(strict_types=1);

final class PurchaseService
{
    public function __construct(
        private readonly Purchase $purchases,
        private readonly Package $packages,
    ) {
    }

    public function simulate(int $userId, int $packageId): array
    {
        $package = $this->packages->findActiveById($packageId);

        if ($package === null) {
            throw new RuntimeException('Pacote não encontrado ou indisponível.', 404);
        }

        return $this->purchases->create($userId, $packageId);
    }

    public function listByUser(int $userId): array
    {
        return $this->purchases->listByUser($userId);
    }

    /**
     * Reserva confirmada cujo dia de referência (purchased_at) ainda não passou.
     * Sem coluna de data de viagem: purchased_at é o proxy acadêmico do início do roteiro.
     *
     * @param array{status?: string, purchased_at?: string} $purchase
     */
    public function isFutureConfirmed(array $purchase): bool
    {
        if ((string) ($purchase['status'] ?? '') !== 'confirmed') {
            return false;
        }

        $raw = substr((string) ($purchase['purchased_at'] ?? ''), 0, 10);
        $start = DateTimeImmutable::createFromFormat('!Y-m-d', $raw);
        if ($start === false) {
            return false;
        }

        return $start >= new DateTimeImmutable('today');
    }

    public function cancel(int $userId, int $purchaseId): void
    {
        $purchase = $this->purchases->findById($purchaseId);
        if ($purchase === null || (int) $purchase['user_id'] !== $userId) {
            throw new RuntimeException('Não foi possível cancelar esta reserva.', 422);
        }

        if (!$this->isFutureConfirmed($purchase)) {
            throw new RuntimeException('Não foi possível cancelar esta reserva.', 422);
        }

        if (!$this->purchases->cancelForUser($purchaseId, $userId)) {
            throw new RuntimeException('Não foi possível cancelar esta reserva.', 422);
        }
    }

    public function totals(): array
    {
        return [
            'purchases' => $this->purchases->countAll(),
        ];
    }
}
