<?php

class Task extends Model
{
    /**
     * Get all tasks across modules.
     */
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT
                tasks.*,
                modules.module_name,
                modules.project_id,
                projects.project_name,
                COALESCE(users.name, project_people.person_name, '-') AS user_name,
                project_people.person_name
             FROM tasks
             INNER JOIN modules ON modules.id = tasks.module_id
             LEFT JOIN projects ON projects.id = modules.project_id
             LEFT JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
             LEFT JOIN project_people ON project_people.id = module_assignments.project_person_id
             LEFT JOIN users ON users.id = project_people.user_id
             ORDER BY tasks.created_at DESC"
        );
    }

    /**
     * Get tasks for a module.
     */
    public function getByModule(int $moduleId): array
    {
        return $this->fetchAll(
            "SELECT
                tasks.*,
                modules.module_name,
                modules.project_id,
                projects.project_name,
                COALESCE(users.name, project_people.person_name, '-') AS user_name,
                project_people.person_name
             FROM tasks
             INNER JOIN modules ON modules.id = tasks.module_id
             LEFT JOIN projects ON projects.id = modules.project_id
             LEFT JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
             LEFT JOIN project_people ON project_people.id = module_assignments.project_person_id
             LEFT JOIN users ON users.id = project_people.user_id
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
            "SELECT
                tasks.*,
                modules.module_name,
                modules.project_id,
                projects.project_name,
                COALESCE(users.name, project_people.person_name, '-') AS user_name,
                project_people.person_name
             FROM tasks
             INNER JOIN modules ON modules.id = tasks.module_id
             LEFT JOIN projects ON projects.id = modules.project_id
             LEFT JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
             LEFT JOIN project_people ON project_people.id = module_assignments.project_person_id
             LEFT JOIN users ON users.id = project_people.user_id
             WHERE tasks.id = :id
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
                deliverable,
                remarks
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
                :deliverable,
                :remarks
            )",
            [
                'module_id' => $data['module_id'],
                'module_assignment_id' => $data['module_assignment_id'] ?? null,
                'task_name' => $data['task_name'],
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'expected_end_date' => $data['expected_end_date'] ?? null,
                'actual_end_date' => $data['actual_end_date'] ?? null,
                'expected_duration' => $data['expected_duration'] ?? null,
                'actual_duration' => $data['actual_duration'] ?? null,
                'progress_percentage' => $data['progress_percentage'] ?? 0,
                'priority' => $data['priority'] ?? 'MEDIUM',
                'status' => $data['status'] ?? 'PENDING',
                'dependencies' => $data['dependencies'] ?? null,
                'milestone' => $data['milestone'] ?? null,
                'deliverable' => $data['deliverable'] ?? null,
                'remarks' => $data['remarks'] ?? null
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
                module_id = :module_id,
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
                deliverable = :deliverable,
                remarks = :remarks
             WHERE id = :id",
            [
                'id' => $id,
                'module_id' => $data['module_id'],
                'module_assignment_id' => $data['module_assignment_id'] ?? null,
                'task_name' => $data['task_name'],
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'expected_end_date' => $data['expected_end_date'] ?? null,
                'actual_end_date' => $data['actual_end_date'] ?? null,
                'expected_duration' => $data['expected_duration'] ?? null,
                'actual_duration' => $data['actual_duration'] ?? null,
                'progress_percentage' => $data['progress_percentage'] ?? 0,
                'priority' => $data['priority'] ?? 'MEDIUM',
                'status' => $data['status'] ?? 'PENDING',
                'dependencies' => $data['dependencies'] ?? null,
                'milestone' => $data['milestone'] ?? null,
                'deliverable' => $data['deliverable'] ?? null,
                'remarks' => $data['remarks'] ?? null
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

    /**
     * Get tasks assigned to a specific user.
     */
    public function getByUser(int $userId): array
    {
        return $this->fetchAll(
            "SELECT DISTINCT
                tasks.*,
                modules.module_name,
                modules.project_id,
                projects.project_name,
                COALESCE(users.name, project_people.person_name, '-') AS user_name,
                project_people.person_name
             FROM tasks
             INNER JOIN modules ON modules.id = tasks.module_id
             LEFT JOIN projects ON projects.id = modules.project_id
             INNER JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
             INNER JOIN project_people ON project_people.id = module_assignments.project_person_id
             LEFT JOIN users ON users.id = project_people.user_id
             WHERE project_people.user_id = :user_id
             ORDER BY tasks.created_at DESC",
            [
                'user_id' => $userId
            ]
        );
    }

    /**
     * Get array of task IDs assigned to a user.
     */
    public function getUserTaskIds(int $userId): array
    {
        $rows = $this->fetchAll(
            "SELECT DISTINCT tasks.id
             FROM tasks
             INNER JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
             INNER JOIN project_people ON project_people.id = module_assignments.project_person_id
             WHERE project_people.user_id = :user_id",
            [
                'user_id' => $userId
            ]
        );

        return array_map(fn($r) => (int) $r['id'], $rows);
    }
}