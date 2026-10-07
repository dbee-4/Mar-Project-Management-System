<?php

class Report extends Model
{
    /**
     * Get a complete project report with people, modules, tasks, and documents.
     */
    public function getProjectReport(int $projectId): ?array
    {
        $project = $this->fetch(
            "SELECT
                projects.*,
                clients.client_name,
                clients.address AS client_address,
                clients.contact_person,
                clients.contact_email,
                clients.contact_phone
             FROM projects
             LEFT JOIN clients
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
                COALESCE(users.name, project_people.person_name, 'Member') AS user_name,
                users.email AS user_email,
                COALESCE(project_people.assigned_at, project_people.created_at) AS assigned_date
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
            "SELECT 
                modules.*,
                GROUP_CONCAT(DISTINCT COALESCE(users.name, project_people.person_name) ORDER BY users.name SEPARATOR ', ') AS assigned_members
             FROM modules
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

        $project['tasks'] = $this->fetchAll(
            "SELECT
                tasks.*,
                modules.module_name,
                COALESCE(users.name, project_people.person_name, '-') AS user_name
             FROM tasks
             INNER JOIN modules ON modules.id = tasks.module_id
             LEFT JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
             LEFT JOIN project_people ON project_people.id = module_assignments.project_person_id
             LEFT JOIN users ON users.id = project_people.user_id
             WHERE modules.project_id = :project_id
             ORDER BY tasks.created_at ASC",
            [
                'project_id' => $projectId
            ]
        );

        $project['documents'] = $this->fetchAll(
            "SELECT
                documents.*,
                users.name AS uploaded_by_name
             FROM documents
             LEFT JOIN users ON users.id = documents.uploaded_by
             WHERE documents.project_id = :project_id
             ORDER BY documents.created_at DESC",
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
                projects.project_code,
                projects.project_name,
                projects.project_type,
                projects.status,
                projects.progress_percentage,
                clients.client_name,
                project_people.role AS member_role,
                project_people.responsibility AS member_responsibility
             FROM projects
             LEFT JOIN clients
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