<?php

class ModuleAssignment extends Model
{
    /**
     * Get all module assignments across projects.
     */
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT
                module_assignments.*,
                project_people.person_name,
                project_people.role,
                COALESCE(users.name, project_people.person_name, 'Member') AS user_name,
                modules.module_name,
                projects.project_name,
                COALESCE(module_assignments.assigned_at, module_assignments.created_at) AS assigned_date
             FROM module_assignments
             INNER JOIN modules ON modules.id = module_assignments.module_id
             LEFT JOIN projects ON projects.id = modules.project_id
             INNER JOIN project_people ON project_people.id = module_assignments.project_person_id
             LEFT JOIN users ON users.id = project_people.user_id
             ORDER BY module_assignments.created_at DESC"
        );
    }

    /**
     * Get people assigned to a module.
     */
    public function getByModule(int $moduleId): array
    {
        return $this->fetchAll(
            "SELECT
                module_assignments.*,
                project_people.person_name,
                project_people.role,
                COALESCE(users.name, project_people.person_name, 'Member') AS user_name,
                modules.module_name,
                projects.project_name,
                COALESCE(module_assignments.assigned_at, module_assignments.created_at) AS assigned_date
             FROM module_assignments
             INNER JOIN modules ON modules.id = module_assignments.module_id
             LEFT JOIN projects ON projects.id = modules.project_id
             INNER JOIN project_people ON project_people.id = module_assignments.project_person_id
             LEFT JOIN users ON users.id = project_people.user_id
             WHERE module_assignments.module_id = :module_id
             ORDER BY module_assignments.created_at ASC",
            [
                'module_id' => $moduleId
            ]
        );
    }

    /**
     * Find a module assignment by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT
                module_assignments.*,
                modules.project_id
             FROM module_assignments
             INNER JOIN modules ON modules.id = module_assignments.module_id
             WHERE module_assignments.id = :id
             LIMIT 1",
            [
                'id' => $id
            ]
        );
    }

    /**
     * Assign a project person to a module.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO module_assignments
            (
                module_id,
                project_person_id,
                responsibility,
                assigned_at,
                removed_at
            )
            VALUES
            (
                :module_id,
                :project_person_id,
                :responsibility,
                :assigned_at,
                :removed_at
            )",
            [
                'module_id' => $data['module_id'],
                'project_person_id' => $data['project_person_id'],
                'responsibility' => $data['responsibility'] ?? null,
                'assigned_at' => $data['assigned_at'] ?? null,
                'removed_at' => $data['removed_at'] ?? null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Remove a module assignment.
     */
    public function delete(int $id): bool
    {
        $statement = $this->query(
            "DELETE FROM module_assignments
             WHERE id = :id",
            [
                'id' => $id
            ]
        );

        return $statement->rowCount() > 0;
    }
}