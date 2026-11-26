<?php

class AccountHeader extends Model
{
    /**
     * Get all account headers ordered by type and name.
     */
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT h.*, u.name AS creator_name,
                    (SELECT COUNT(*) FROM account_transactions t WHERE t.header_id = h.id) AS transaction_count
             FROM account_headers h
             LEFT JOIN users u ON u.id = h.created_by
             ORDER BY h.type ASC, h.name ASC"
        );
    }

    /**
     * Find a header by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT * FROM account_headers WHERE id = :id LIMIT 1",
            ['id' => $id]
        );
    }

    /**
     * Find a header by name.
     */
    public function findByName(string $name): ?array
    {
        return $this->fetch(
            "SELECT * FROM account_headers WHERE name = :name LIMIT 1",
            ['name' => $name]
        );
    }

    /**
     * Create a new account header.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO account_headers (name, type, description, created_by)
             VALUES (:name, :type, :description, :created_by)",
            [
                'name' => $data['name'],
                'type' => $data['type'],
                'description' => $data['description'] ?? null,
                'created_by' => $data['created_by'] ?? null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Update an existing account header.
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->query(
            "UPDATE account_headers
             SET name = :name, type = :type, description = :description
             WHERE id = :id",
            [
                'id' => $id,
                'name' => $data['name'],
                'type' => $data['type'],
                'description' => $data['description'] ?? null
            ]
        );

        return $stmt->rowCount() >= 0;
    }

    /**
     * Delete an account header (fails if used by transactions).
     */
    public function delete(int $id): bool
    {
        $stmt = $this->query(
            "DELETE FROM account_headers WHERE id = :id",
            ['id' => $id]
        );

        return $stmt->rowCount() > 0;
    }
}
