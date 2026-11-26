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
     * Get all users with full signup/profile details (for Admin).
     */
    public function getAllUsers(): array
    {
        return $this->fetchAll(
            "SELECT *
             FROM users
             ORDER BY created_at DESC, id DESC"
        );
    }

    /**
     * Create a new user.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO users
            (name, email, mobile_number, gender, date_of_joining, date_of_birth, category, department, study_year, profile_photo, password, role, status)
            VALUES
            (:name, :email, :mobile_number, :gender, :date_of_joining, :date_of_birth, :category, :department, :study_year, :profile_photo, :password, :role, :status)",
            [
                'name' => $data['name'],
                'email' => $data['email'],
                'mobile_number' => $data['mobile_number'] ?? null,
                'gender' => $data['gender'] ?? null,
                'date_of_joining' => $data['date_of_joining'] ?? null,
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'category' => $data['category'] ?? 'STAFF',
                'department' => $data['department'] ?? null,
                'study_year' => $data['study_year'] ?? null,
                'profile_photo' => $data['profile_photo'] ?? null,
                'password' => password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                ),
                'role' => $data['role'] ?? 'TRAINEE',
                'status' => $data['status'] ?? 'ACTIVE'
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Update user role and status (Admin only).
     */
    public function updateRoleAndStatus(int $id, string $role, string $status): bool
    {
        $stmt = $this->query(
            "UPDATE users
             SET role = :role, status = :status
             WHERE id = :id",
            [
                'id' => $id,
                'role' => $role,
                'status' => $status
            ]
        );

        return $stmt->rowCount() >= 0;
    }

    /**
     * Update a user's own profile details.
     */
    public function updateProfile(int $id, array $data): bool
    {
        $params = [
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'],
            'mobile_number' => $data['mobile_number'] ?? null,
            'gender' => $data['gender'] ?? null,
            'date_of_joining' => $data['date_of_joining'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'category' => $data['category'] ?? 'STAFF',
            'department' => $data['department'] ?? null,
            'study_year' => $data['study_year'] ?? null,
        ];

        $setClauses = [
            'name = :name',
            'email = :email',
            'mobile_number = :mobile_number',
            'gender = :gender',
            'date_of_joining = :date_of_joining',
            'date_of_birth = :date_of_birth',
            'category = :category',
            'department = :department',
            'study_year = :study_year',
        ];

        if (!empty($data['profile_photo'])) {
            $setClauses[] = 'profile_photo = :profile_photo';
            $params['profile_photo'] = $data['profile_photo'];
        }

        if (!empty($data['password'])) {
            $setClauses[] = 'password = :password';
            $params['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $sql = 'UPDATE users SET ' . implode(', ', $setClauses) . ' WHERE id = :id';
        $stmt = $this->query($sql, $params);

        return $stmt->rowCount() >= 0;
    }
}