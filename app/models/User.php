<?php

class User extends Model
{
    /**
     * Find a user by email.
     */
    public function findByEmail(string $email): ?array
    {
        return $this->fetch(
            "SELECT *
             FROM users
             WHERE email = :email
             LIMIT 1",
            [
                'email' => $email
            ]
        );
    }

    /**
     * Find a user by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT *
             FROM users
             WHERE id = :id
             LIMIT 1",
            [
                'id' => $id
            ]
        );
    }

    /**
     * Get all active users.
     */
    public function getActiveUsers(): array
    {
        return $this->fetchAll(
            "SELECT id, name, email, role
             FROM users
             WHERE status = 'ACTIVE' OR status = 'active'
             ORDER BY name ASC"
        );
    }

    /**
     * Create a new user.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO users
            (name, email, password, role, status)
            VALUES
            (:name, :email, :password, :role, :status)",
            [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                ),
                'role' => $data['role'] ?? 'TEAM_MEMBER',
                'status' => $data['status'] ?? 'ACTIVE'
            ]
        );

        return $this->lastInsertId();
    }
}