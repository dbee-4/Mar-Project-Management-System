<?php

class Task extends Model
{
    /**
     * Get tasks for a module.
     */
    public function getByModule(int $moduleId): array
    {
        return $this->fetchAll(
            "SELECT
                tasks.*,
                project_people.person_name,
                users.name AS user_name
             FROM tasks
             LEFT JOIN module_assignments
                ON module_assignments.id =
                   tasks.module_assignment_id
             LEFT JOIN project_people
                ON project_people.id =
                   module_assignments.project_person_id
             LEFT JOIN users
                ON users.id = project_people.user_id
             WHERE tasks.module_id = :module_id
             ORDER BY tasks.created_at ASC",
            [
                'module_id' => $moduleId
            ]
        );
    }

    /**
     * Find a task by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT *
             FROM tasks
             WHERE id = :id
             LIMIT 1",
            [
                'id' => $id
            ]
        );
    }

    /**
     * Create a task.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO tasks
            (
                module_id,
                module_assignment_id,
                task_name,
                description,
                start_date,
                expected_end_date,
                actual_end_date,
                expected_duration,
                actual_duration,
                progress_percentage,
                priority,
                status,
                dependencies,
                milestone,
                deliverable
            )
            VALUES
            (
                :module_id,
                :module_assignment_id,
                :task_name,
                :description,
                :start_date,
                :expected_end_date,
                :actual_end_date,
                :expected_duration,
                :actual_duration,
                :progress_percentage,
                :priority,
                :status,
                :dependencies,
                :milestone,
                :deliverable
            )",
            [
                'module_id' => $data['module_id'],
                'module_assignment_id' =>
                    $data['module_assignment_id'] ?? null,
                'task_name' => $data['task_name'],
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'expected_end_date' =>
                    $data['expected_end_date'] ?? null,
                'actual_end_date' =>
                    $data['actual_end_date'] ?? null,
                'expected_duration' =>
                    $data['expected_duration'] ?? null,
                'actual_duration' =>
                    $data['actual_duration'] ?? null,
                'progress_percentage' =>
                    $data['progress_percentage'] ?? 0,
                'priority' => $data['priority'] ?? null,
                'status' => $data['status'] ?? 'TODO',
                'dependencies' => $data['dependencies'] ?? null,
                'milestone' => $data['milestone'] ?? null,
                'deliverable' => $data['deliverable'] ?? null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Update a task.
     */
    public function update(int $id, array $data): bool
    {
        $statement = $this->query(
            "UPDATE tasks
             SET
                module_assignment_id = :module_assignment_id,
                task_name = :task_name,
                description = :description,
                start_date = :start_date,
                expected_end_date = :expected_end_date,
                actual_end_date = :actual_end_date,
                expected_duration = :expected_duration,
                actual_duration = :actual_duration,
                progress_percentage = :progress_percentage,
                priority = :priority,
                status = :status,
                dependencies = :dependencies,
                milestone = :milestone,
                deliverable = :deliverable
             WHERE id = :id",
            [
                'id' => $id,
                'module_assignment_id' =>
                    $data['module_assignment_id'] ?? null,
                'task_name' => $data['task_name'],
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'expected_end_date' =>
                    $data['expected_end_date'] ?? null,
                'actual_end_date' =>
                    $data['actual_end_date'] ?? null,
                'expected_duration' =>
                    $data['expected_duration'] ?? null,
                'actual_duration' =>
                    $data['actual_duration'] ?? null,
                'progress_percentage' =>
                    $data['progress_percentage'] ?? 0,
                'priority' => $data['priority'] ?? null,
                'status' => $data['status'] ?? 'TODO',
                'dependencies' => $data['dependencies'] ?? null,
                'milestone' => $data['milestone'] ?? null,
                'deliverable' => $data['deliverable'] ?? null
            ]
        );

        return $statement->rowCount() > 0;
    }

    /**
     * Delete a task.
     */
    public function delete(int $id): bool
    {
        $statement = $this->query(
            "DELETE FROM tasks
             WHERE id = :id",
            [
                'id' => $id
            ]
        );

        return $statement->rowCount() > 0;
    }
}