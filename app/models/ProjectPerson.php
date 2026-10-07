<?php

class ProjectPerson extends Model
{
    /**
     * Get all assigned people across projects.
     */
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT
                project_people.*,
                COALESCE(users.name, project_people.person_name, 'Member') AS user_name,
                users.email AS user_email,
                projects.project_name,
                COALESCE(project_people.assigned_at, project_people.created_at) AS assigned_date
             FROM project_people
             LEFT JOIN projects ON projects.id = project_people.project_id
             LEFT JOIN users ON users.id = project_people.user_id
             ORDER BY project_people.created_at DESC"
        );
    }

    /**
     * Get people assigned to a project.
     */
    public function getByProject(int $projectId): array
    {
        return $this->fetchAll(
            "SELECT
                project_people.*,
                COALESCE(users.name, project_people.person_name, 'Member') AS user_name,
                users.email AS user_email,
                projects.project_name,
                COALESCE(project_people.assigned_at, project_people.created_at) AS assigned_date
             FROM project_people
             LEFT JOIN projects ON projects.id = project_people.project_id
             LEFT JOIN users ON users.id = project_people.user_id
             WHERE project_people.project_id = :project_id
             ORDER BY project_people.created_at ASC",
            [
                'project_id' => $projectId
            ]
        );
    }

    /**
     * Find a project person by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT
                project_people.*,
                COALESCE(users.name, project_people.person_name, 'Member') AS user_name,
                users.email AS user_email,
                projects.project_name
             FROM project_people
             LEFT JOIN projects ON projects.id = project_people.project_id
             LEFT JOIN users ON users.id = project_people.user_id
             WHERE project_people.id = :id
             LIMIT 1",
            [
                'id' => $id
            ]
        );
    }

    /**
     * Assign a person to a project.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO project_people
            (
                project_id,
                user_id,
                person_name,
                role,
                responsibility,
                assigned_at,
                removed_at
            )
            VALUES
            (
                :project_id,
                :user_id,
                :person_name,
                :role,
                :responsibility,
                :assigned_at,
                :removed_at
            )",
            [
                'project_id' => $data['project_id'],
                'user_id' => $data['user_id'] ?? null,
                'person_name' => $data['person_name'] ?? null,
                'role' => $data['role'] ?? null,
                'responsibility' => $data['responsibility'] ?? null,
                'assigned_at' => $data['assigned_at'] ?? null,
                'removed_at' => $data['removed_at'] ?? null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Remove a person from a project.
     */
    public function delete(int $id): bool
    {
        $statement = $this->query(
            "DELETE FROM project_people
             WHERE id = :id",
            [
                'id' => $id
            ]
        );

        return $statement->rowCount() > 0;
    }
}