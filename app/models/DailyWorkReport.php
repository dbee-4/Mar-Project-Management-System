<?php

class DailyWorkReport extends Model
{

    public function findById(int $id): ?array
    {
    return $this->fetch(
        "SELECT
            daily_work_reports.*,
            users.name AS user_name,
            tasks.task_name
         FROM daily_work_reports
         INNER JOIN users
            ON users.id = daily_work_reports.user_id
         INNER JOIN tasks
            ON tasks.id = daily_work_reports.task_id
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
                users.name AS user_name
             FROM daily_work_reports
             INNER JOIN users
                ON users.id = daily_work_reports.user_id
             WHERE daily_work_reports.task_id = :task_id
             ORDER BY report_date DESC",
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
                tasks.task_name
             FROM daily_work_reports
             INNER JOIN tasks
                ON tasks.id = daily_work_reports.task_id
             WHERE daily_work_reports.user_id = :user_id
             ORDER BY report_date DESC",
            [
                'user_id' => $userId
            ]
        );
    }

    /**
     * Create a daily work report.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO daily_work_reports
            (
                task_id,
                user_id,
                report_date,
                work_description,
                hours_worked,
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
                :hours_worked,
                :progress_percentage,
                :status,
                :remarks
            )",
            [
                'task_id' => $data['task_id'],
                'user_id' => $data['user_id'],
                'report_date' => $data['report_date'],
                'work_description' => $data['work_description'],
                'hours_worked' => $data['hours_worked'] ?? null,
                'progress_percentage' =>
                    $data['progress_percentage'] ?? null,
                'status' => $data['status'] ?? 'WORKING',
                'remarks' => $data['remarks'] ?? null
            ]
        );

        return $this->lastInsertId();
    }
}