<?php

class Module extends Model
{
    /**
     * Get all modules with project name and assigned members.
     */
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT
                modules.*,
                projects.project_name,
                GROUP_CONCAT(DISTINCT COALESCE(users.name, project_people.person_name) ORDER BY users.name SEPARATOR ', ') AS assigned_members
             FROM modules
             LEFT JOIN projects ON projects.id = modules.project_id
             LEFT JOIN module_assignments ON module_assignments.module_id = modules.id
             LEFT JOIN project_people ON project_people.id = module_assignments.project_person_id
             LEFT JOIN users ON users.id = project_people.user_id
             GROUP BY modules.id
             ORDER BY modules.created_at DESC"
        );
    }

    /**
     * Get modules for a project with assigned members.
     */
    public function getByProject(int $projectId): array
    {
        return $this->fetchAll(
            "SELECT
                modules.*,
                projects.project_name,
                GROUP_CONCAT(DISTINCT COALESCE(users.name, project_people.person_name) ORDER BY users.name SEPARATOR ', ') AS assigned_members
             FROM modules
             LEFT JOIN projects ON projects.id = modules.project_id
             LEFT JOIN module_assignments ON module_assignments.module_id = modules.id
             LEFT JOIN project_people ON project_people.id = module_assignments.project_person_id
             LEFT JOIN users ON users.id = project_people.user_id
             WHERE modules.project_id = :project_id
             GROUP BY modules.id
             ORDER BY modules.created_at ASC",
            [
                'project_id' => $projectId
            ]
        );
    }

    /**
     * Find a module by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT
                modules.*,
                projects.project_name
             FROM modules
             LEFT JOIN projects ON projects.id = modules.project_id
             WHERE modules.id = :id
             LIMIT 1",
            [
                'id' => $id
            ]
        );
    }

    /**
     * Create a module.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO modules
            (
                project_id,
                module_name,
                description,
                start_date,
                expected_end_date,
                actual_end_date,
                status,
                progress_percentage
            )
            VALUES
            (
                :project_id,
                :module_name,
                :description,
                :start_date,
                :expected_end_date,
                :actual_end_date,
                :status,
                :progress_percentage
            )",
            [
                'project_id' => $data['project_id'],
                'module_name' => $data['module_name'],
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'expected_end_date' => $data['expected_end_date'] ?? null,
                'actual_end_date' => $data['actual_end_date'] ?? null,
                'status' => $data['status'] ?? 'PLANNED',
                'progress_percentage' => $data['progress_percentage'] ?? 0
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Update a module.
     */
    public function update(int $id, array $data): bool
    {
        $statement = $this->query(
            "UPDATE modules
             SET
                project_id = :project_id,
                module_name = :module_name,
                description = :description,
                start_date = :start_date,
                expected_end_date = :expected_end_date,
                actual_end_date = :actual_end_date,
                status = :status,
                progress_percentage = :progress_percentage
             WHERE id = :id",
            [
                'id' => $id,
                'project_id' => $data['project_id'],
                'module_name' => $data['module_name'],
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'expected_end_date' => $data['expected_end_date'] ?? null,
                'actual_end_date' => $data['actual_end_date'] ?? null,
                'status' => $data['status'] ?? 'PLANNED',
                'progress_percentage' => $data['progress_percentage'] ?? 0
            ]
        );

        return $statement->rowCount() > 0;
    }

    /**
     * Delete a module.
     */
    public function delete(int $id): bool
    {
        $statement = $this->query(
            "DELETE FROM modules
             WHERE id = :id",
            [
                'id' => $id
            ]
        );

        return $statement->rowCount() > 0;
    }

    /**
     * Get modules assigned to or associated with a user.
     */
    public function getByUser(int $userId): array
    {
        return $this->fetchAll(
            "SELECT
                modules.*,
                projects.project_name,
                (SELECT GROUP_CONCAT(DISTINCT COALESCE(u.name, pp.person_name) ORDER BY u.name SEPARATOR ', ')
                 FROM module_assignments ma
                 LEFT JOIN project_people pp ON pp.id = ma.project_person_id
                 LEFT JOIN users u ON u.id = pp.user_id
                 WHERE ma.module_id = modules.id) AS assigned_members
             FROM modules
             INNER JOIN projects ON projects.id = modules.project_id
             WHERE modules.id IN (
                 SELECT ma2.module_id FROM module_assignments ma2
                 INNER JOIN project_people pp2 ON pp2.id = ma2.project_person_id
                 WHERE pp2.user_id = :user_id
             ) OR modules.project_id IN (
                 SELECT project_id FROM project_people WHERE user_id = :user_id2
             )
             ORDER BY modules.created_at DESC",
            [
                'user_id' => $userId,
                'user_id2' => $userId
            ]
        );
    }
}