<?php

declare(strict_types=1);

final class Package
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findActiveWithDestinations(): array
    {
        $statement = $this->pdo->query(
            'SELECT p.id, p.title, p.summary, p.description, p.duration_days, p.price,
                    d.id AS destination_id, d.name AS destination_name, d.image_path
             FROM packages p
             INNER JOIN destinations d ON d.id = p.destination_id
             WHERE p.is_active = TRUE AND d.is_active = TRUE
             ORDER BY p.title ASC, p.id ASC'
        );

        return $statement->fetchAll();
    }

    /**
     * Destinos distintos com pelo menos um pacote ativo em destaque (mosaico).
     *
     * @return list<array{id: int|string, name: string, image_path: ?string}>
     */
    public function findFeaturedDestinations(): array
    {
        $statement = $this->pdo->query(
            'SELECT d.id, d.name, d.image_path
             FROM destinations d
             INNER JOIN packages p ON p.destination_id = d.id
             WHERE p.is_featured = TRUE
               AND p.is_active = TRUE
               AND d.is_active = TRUE
             GROUP BY d.id, d.name, d.image_path
             ORDER BY MIN(p.id) ASC'
        );

        return $statement->fetchAll();
    }

    public function findActiveById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.id, p.title, p.summary, p.description, p.duration_days, p.price, p.is_active, p.is_featured,
                    d.id AS destination_id, d.name AS destination_name,
                    d.description AS destination_description, d.image_path
             FROM packages p
             INNER JOIN destinations d ON d.id = p.destination_id
             WHERE p.id = :id AND p.is_active = TRUE AND d.is_active = TRUE
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $package = $statement->fetch();

        return $package === false ? null : $package;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.id, p.destination_id, p.title, p.summary, p.description, p.duration_days,
                    p.price, p.is_active, p.is_featured, p.created_at, p.updated_at,
                    d.name AS destination_name
             FROM packages p
             INNER JOIN destinations d ON d.id = p.destination_id
             WHERE p.id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $package = $statement->fetch();

        return $package === false ? null : $package;
    }

    public function findAllWithDestinations(): array
    {
        $statement = $this->pdo->query(
            'SELECT p.id, p.destination_id, p.title, p.summary, p.description, p.duration_days,
                    p.price, p.is_active, p.is_featured, d.name AS destination_name
             FROM packages p
             INNER JOIN destinations d ON d.id = p.destination_id
             ORDER BY p.is_active DESC, p.is_featured DESC, p.title ASC, p.id ASC'
        );

        return $statement->fetchAll();
    }

    public function create(array $data): array
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO packages (
                 destination_id, title, summary, description, duration_days, price, is_active, is_featured
             ) VALUES (
                 :destination_id, :title, :summary, :description, :duration_days, :price, :is_active, :is_featured
             )'
        );
        $statement->execute([
            'destination_id' => $data['destination_id'],
            'title' => $data['title'],
            'summary' => $data['summary'],
            'description' => $data['description'],
            'duration_days' => $data['duration_days'],
            'price' => $data['price'],
            'is_active' => $data['is_active'] ? 1 : 0,
            'is_featured' => $data['is_featured'] ? 1 : 0,
        ]);

        $created = $this->findById((int) $this->pdo->lastInsertId());

        if ($created === null) {
            throw new RuntimeException('Pacote criado, mas não pôde ser recarregado.');
        }

        return $created;
    }

    public function update(int $id, array $data): array
    {
        $statement = $this->pdo->prepare(
            'UPDATE packages
             SET destination_id = :destination_id,
                 title = :title,
                 summary = :summary,
                 description = :description,
                 duration_days = :duration_days,
                 price = :price,
                 is_active = :is_active,
                 is_featured = :is_featured
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'destination_id' => $data['destination_id'],
            'title' => $data['title'],
            'summary' => $data['summary'],
            'description' => $data['description'],
            'duration_days' => $data['duration_days'],
            'price' => $data['price'],
            'is_active' => $data['is_active'] ? 1 : 0,
            'is_featured' => $data['is_featured'] ? 1 : 0,
        ]);

        $updated = $this->findById($id);

        if ($updated === null) {
            throw new RuntimeException('Pacote atualizado, mas não pôde ser recarregado.');
        }

        return $updated;
    }

    public function deactivate(int $id): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE packages SET is_active = FALSE WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    public function hardDelete(int $id): void
    {
        $statement = $this->pdo->prepare('DELETE FROM packages WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
