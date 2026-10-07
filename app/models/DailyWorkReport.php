<?php

class DailyWorkReport extends Model
{
    /**
     * Get all daily work reports.
     */
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT
                daily_work_reports.*,
                daily_work_reports.hours_spent AS hours_worked,
                users.name AS user_name,
                tasks.task_name,
                modules.module_name,
                projects.project_name
             FROM daily_work_reports
             INNER JOIN tasks ON tasks.id = daily_work_reports.task_id
             LEFT JOIN modules ON modules.id = tasks.module_id
             LEFT JOIN projects ON projects.id = modules.project_id
             LEFT JOIN users ON users.id = daily_work_reports.user_id
             ORDER BY daily_work_reports.report_date DESC, daily_work_reports.id DESC"
        );
    }

    /**
     * Find a report by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT
                daily_work_reports.*,
                daily_work_reports.hours_spent AS hours_worked,
                users.name AS user_name,
                users.email AS user_email,
                tasks.task_name,
                modules.module_name,
                projects.project_name
             FROM daily_work_reports
             INNER JOIN tasks ON tasks.id = daily_work_reports.task_id
             LEFT JOIN modules ON modules.id = tasks.module_id
             LEFT JOIN projects ON projects.id = modules.project_id
             LEFT JOIN users ON users.id = daily_work_reports.user_id
             WHERE daily_work_reports.id = :id
             LIMIT 1",
            [
                'id' => $id
            ]
        );
    }

    /**
     * Get reports for a task.
     */
    public function getByTask(int $taskId): array
    {
        return $this->fetchAll(
            "SELECT
                daily_work_reports.*,
                daily_work_reports.hours_spent AS hours_worked,
                users.name AS user_name,
                tasks.task_name
             FROM daily_work_reports
             INNER JOIN tasks ON tasks.id = daily_work_reports.task_id
             LEFT JOIN users ON users.id = daily_work_reports.user_id
             WHERE daily_work_reports.task_id = :task_id
             ORDER BY daily_work_reports.report_date DESC, daily_work_reports.id DESC",
            [
                'task_id' => $taskId
            ]
        );
    }

    /**
     * Get reports submitted by a user.
     */
    public function getByUser(int $userId): array
    {
        return $this->fetchAll(
            "SELECT
                daily_work_reports.*,
                daily_work_reports.hours_spent AS hours_worked,
                users.name AS user_name,
                tasks.task_name,
                modules.module_name,
                projects.project_name
             FROM daily_work_reports
             INNER JOIN tasks ON tasks.id = daily_work_reports.task_id
             LEFT JOIN modules ON modules.id = tasks.module_id
             LEFT JOIN projects ON projects.id = modules.project_id
             LEFT JOIN users ON users.id = daily_work_reports.user_id
             WHERE daily_work_reports.user_id = :user_id
             ORDER BY daily_work_reports.report_date DESC, daily_work_reports.id DESC",
            [
                'user_id' => $userId
            ]
        );
    }

    /**
     * Get reports for a project.
     */
    public function getByProject(int $projectId): array
    {
        return $this->fetchAll(
            "SELECT
                daily_work_reports.*,
                daily_work_reports.hours_spent AS hours_worked,
                users.name AS user_name,
                tasks.task_name,
                modules.module_name,
                projects.project_name
             FROM daily_work_reports
             INNER JOIN tasks ON tasks.id = daily_work_reports.task_id
             INNER JOIN modules ON modules.id = tasks.module_id
             INNER JOIN projects ON projects.id = modules.project_id
             LEFT JOIN users ON users.id = daily_work_reports.user_id
             WHERE projects.id = :project_id
             ORDER BY daily_work_reports.report_date DESC, daily_work_reports.id DESC",
            [
                'project_id' => $projectId
            ]
        );
    }

    /**
     * Create a daily work report.
     */
    public function create(array $data): string
    {
        $hours = $data['hours_spent'] ?? $data['hours_worked'] ?? null;
        $status = $data['status'] ?? 'IN_PROGRESS';
        if ($status === 'WORKING') {
            $status = 'IN_PROGRESS';
        }

        $this->query(
            "INSERT INTO daily_work_reports
            (
                task_id,
                user_id,
                report_date,
                work_description,
                page_link,
                tables_used,
                new_tables_fields,
                hours_spent,
                progress_percentage,
                status,
                remarks
            )
            VALUES
            (
                :task_id,
                :user_id,
                :report_date,
                :work_description,
                :page_link,
                :tables_used,
                :new_tables_fields,
                :hours_spent,
                :progress_percentage,
                :status,
                :remarks
            )",
            [
                'task_id' => $data['task_id'],
                'user_id' => $data['user_id'],
                'report_date' => $data['report_date'],
                'work_description' => $data['work_description'] ?? '',
                'page_link' => !empty($data['page_link']) ? trim($data['page_link']) : null,
                'tables_used' => !empty($data['tables_used']) ? trim($data['tables_used']) : null,
                'new_tables_fields' => !empty($data['new_tables_fields']) ? trim($data['new_tables_fields']) : null,
                'hours_spent' => $hours,
                'progress_percentage' => $data['progress_percentage'] ?? null,
                'status' => $status,
                'remarks' => !empty($data['remarks']) ? trim($data['remarks']) : null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Update an existing daily work report.
     */
    public function update(int $id, array $data): bool
    {
        $hours = $data['hours_spent'] ?? $data['hours_worked'] ?? null;
        $status = $data['status'] ?? 'IN_PROGRESS';
        if ($status === 'WORKING') {
            $status = 'IN_PROGRESS';
        }

        $stmt = $this->query(
            "UPDATE daily_work_reports SET
                task_id = :task_id,
                report_date = :report_date,
                work_description = :work_description,
                page_link = :page_link,
                tables_used = :tables_used,
                new_tables_fields = :new_tables_fields,
                hours_spent = :hours_spent,
                progress_percentage = :progress_percentage,
                status = :status,
                remarks = :remarks
            WHERE id = :id",
            [
                'id' => $id,
                'task_id' => $data['task_id'],
                'report_date' => $data['report_date'],
                'work_description' => $data['work_description'] ?? '',
                'page_link' => !empty($data['page_link']) ? trim($data['page_link']) : null,
                'tables_used' => !empty($data['tables_used']) ? trim($data['tables_used']) : null,
                'new_tables_fields' => !empty($data['new_tables_fields']) ? trim($data['new_tables_fields']) : null,
                'hours_spent' => $hours,
                'progress_percentage' => $data['progress_percentage'] ?? null,
                'status' => $status,
                'remarks' => !empty($data['remarks']) ? trim($data['remarks']) : null
            ]
        );

        return $stmt->rowCount() >= 0;
    }

    /**
     * Delete a report.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->query("DELETE FROM daily_work_reports WHERE id = :id", ['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}