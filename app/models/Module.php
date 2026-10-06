<?php

class Module extends Model
{
    /**
     * Get modules for a project.
     */
    public function getByProject(int $projectId): array
    {
        return $this->fetchAll(
            "SELECT *
             FROM modules
             WHERE project_id = :project_id
             ORDER BY created_at ASC",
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
            "SELECT *
             FROM modules
             WHERE id = :id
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
}