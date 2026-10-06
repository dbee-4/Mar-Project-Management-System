<?php

class ModuleAssignment extends Model
{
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
                users.name AS user_name
             FROM module_assignments
             INNER JOIN project_people
                ON project_people.id =
                   module_assignments.project_person_id
             LEFT JOIN users
                ON users.id = project_people.user_id
             WHERE module_assignments.module_id = :module_id
             ORDER BY module_assignments.created_at ASC",
            [
                'module_id' => $moduleId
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