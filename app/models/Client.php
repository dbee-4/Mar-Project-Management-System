<?php

class Client extends Model
{
    /**
     * Get all clients.
     */
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT
                clients.*,
                clients.contact_phone AS phone,
                clients.contact_email AS email,
                (SELECT COUNT(*) FROM projects WHERE projects.client_id = clients.id) AS project_count
             FROM clients
             ORDER BY clients.client_name ASC"
        );
    }

    /**
     * Find a client by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT
                clients.*,
                clients.contact_phone AS phone,
                clients.contact_email AS email,
                (SELECT COUNT(*) FROM projects WHERE projects.client_id = clients.id) AS project_count
             FROM clients
             WHERE clients.id = :id
             LIMIT 1",
            [
                'id' => $id
            ]
        );
    }

    /**
     * Create a client.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO clients
            (
                client_name,
                address,
                contact_person,
                contact_email,
                contact_phone
            )
            VALUES
            (
                :client_name,
                :address,
                :contact_person,
                :contact_email,
                :contact_phone
            )",
            [
                'client_name' => $data['client_name'],
                'address' => $data['address'] ?? null,
                'contact_person' => $data['contact_person'] ?? null,
                'contact_email' => $data['contact_email'] ?? $data['email'] ?? null,
                'contact_phone' => $data['contact_phone'] ?? $data['phone'] ?? null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Update a client.
     */
    public function update(int $id, array $data): bool
    {
        $statement = $this->query(
            "UPDATE clients
             SET
                client_name = :client_name,
                address = :address,
                contact_person = :contact_person,
                contact_email = :contact_email,
                contact_phone = :contact_phone
             WHERE id = :id",
            [
                'id' => $id,
                'client_name' => $data['client_name'],
                'address' => $data['address'] ?? null,
                'contact_person' => $data['contact_person'] ?? null,
                'contact_email' => $data['contact_email'] ?? $data['email'] ?? null,
                'contact_phone' => $data['contact_phone'] ?? $data['phone'] ?? null
            ]
        );

        return $statement->rowCount() > 0;
    }

    /**
     * Delete a client.
     */
    public function delete(int $id): bool
    {
        $statement = $this->query(
            "DELETE FROM clients
             WHERE id = :id",
            [
                'id' => $id
            ]
        );

        return $statement->rowCount() > 0;
    }
}