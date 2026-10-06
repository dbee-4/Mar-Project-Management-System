<?php

class Report extends Model
{
    /**
     * Get a complete project report.
     */
    public function getProjectReport(int $projectId): ?array
    {
        $project = $this->fetch(
            "SELECT
                projects.*,
                clients.name AS client_name,
                clients.address AS client_address,
                clients.contact_person,
                clients.contact_email,
                clients.contact_phone
             FROM projects
             INNER JOIN clients
                ON clients.id = projects.client_id
             WHERE projects.id = :project_id
             LIMIT 1",
            [
                'project_id' => $projectId
            ]
        );

        if (!$project) {
            return null;
        }

        $project['people'] = $this->fetchAll(
            "SELECT
                project_people.*,
                users.name AS user_name,
                users.email AS user_email
             FROM project_people
             LEFT JOIN users
                ON users.id = project_people.user_id
             WHERE project_people.project_id = :project_id
             ORDER BY project_people.created_at ASC",
            [
                'project_id' => $projectId
            ]
        );

        $project['modules'] = $this->fetchAll(
            "SELECT *
             FROM modules
             WHERE project_id = :project_id
             ORDER BY created_at ASC",
            [
                'project_id' => $projectId
            ]
        );

        return $project;
    }

    /**
     * Get projects for a member.
     */
    public function getMemberProjects(int $userId): array
    {
        return $this->fetchAll(
            "SELECT DISTINCT
                projects.id,
                projects.project_name,
                projects.project_type,
                projects.status,
                projects.progress_percentage,
                clients.name AS client_name
             FROM projects
             INNER JOIN clients
                ON clients.id = projects.client_id
             INNER JOIN project_people
                ON project_people.project_id = projects.id
             WHERE project_people.user_id = :user_id
             ORDER BY projects.created_at DESC",
            [
                'user_id' => $userId
            ]
        );
    }
}