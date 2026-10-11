<?php

class Project extends Model
{
    /**
     * Get all projects with client name.
     */
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT
                projects.*,
                clients.client_name AS client_name
             FROM projects
             INNER JOIN clients
                ON clients.id = projects.client_id
             ORDER BY projects.created_at DESC"
        );
    }

    /**
     * Find a project by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT
                projects.*,
                clients.client_name AS client_name,
                clients.address AS client_address,
                clients.contact_person AS client_contact_person,
                clients.contact_email AS client_contact_email,
                clients.contact_phone AS client_contact_phone
             FROM projects
             LEFT JOIN clients
                ON clients.id = projects.client_id
             WHERE projects.id = :id
             LIMIT 1",
            [
                'id' => $id
            ]
        );
    }

    /**
     * Get projects by type.
     */
    public function getByType(string $type): array
    {
        return $this->fetchAll(
            "SELECT
                projects.*,
                clients.client_name AS client_name
             FROM projects
             INNER JOIN clients
                ON clients.id = projects.client_id
             WHERE projects.project_type = :project_type
             ORDER BY projects.created_at DESC",
            [
                'project_type' => $type
            ]
        );
    }

    /**
     * Create a project.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO projects
            (
                client_id,
                project_code,
                project_name,
                project_type,
                reception_source,
                director,
                staff_coordinator,
                project_manager,
                start_date,
                expected_end_date,
                actual_end_date,
                expected_duration,
                actual_duration,
                progress_percentage,
                priority,
                status,
                purpose,
                objectives,
                scope,
                description,
                tech_stack,
                budget,
                payment_status,
                payment_date,
                remaining_amount,
                remaining_payment_date,
                risks
            )
            VALUES
            (
                :client_id,
                :project_code,
                :project_name,
                :project_type,
                :reception_source,
                :director,
                :staff_coordinator,
                :project_manager,
                :start_date,
                :expected_end_date,
                :actual_end_date,
                :expected_duration,
                :actual_duration,
                :progress_percentage,
                :priority,
                :status,
                :purpose,
                :objectives,
                :scope,
                :description,
                :tech_stack,
                :budget,
                :payment_status,
                :payment_date,
                :remaining_amount,
                :remaining_payment_date,
                :risks
            )",
            [
                'client_id' => $data['client_id'],
                'project_code' => $data['project_code'] ?? null,
                'project_name' => $data['project_name'],
                'project_type' => $data['project_type'] ?? 'ACTIVE',
                'reception_source' => $data['reception_source'] ?? null,
                'director' => $data['director'] ?? null,
                'staff_coordinator' => $data['staff_coordinator'] ?? null,
                'project_manager' => $data['project_manager'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'expected_end_date' => $data['expected_end_date'] ?? null,
                'actual_end_date' => $data['actual_end_date'] ?? null,
                'expected_duration' => $data['expected_duration'] ?? null,
                'actual_duration' => $data['actual_duration'] ?? null,
                'progress_percentage' => $data['progress_percentage'] ?? 0,
                'priority' => $data['priority'] ?? null,
                'status' => $data['status'] ?? 'PLANNED',
                'purpose' => $data['purpose'] ?? null,
                'objectives' => $data['objectives'] ?? null,
                'scope' => $data['scope'] ?? null,
                'description' => $data['description'] ?? null,
                'tech_stack' => $data['tech_stack'] ?? null,
                'budget' => $data['budget'] ?? null,
                'payment_status' => $data['payment_status'] ?? null,
                'payment_date' => $data['payment_date'] ?? null,
                'remaining_amount' => $data['remaining_amount'] ?? null,
                'remaining_payment_date' => $data['remaining_payment_date'] ?? null,
                'risks' => $data['risks'] ?? null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Update a project.
     */
    public function update(int $id, array $data): bool
    {
        $statement = $this->query(
            "UPDATE projects
             SET
                client_id = :client_id,
                project_code = :project_code,
                project_name = :project_name,
                project_type = :project_type,
                reception_source = :reception_source,
                director = :director,
                staff_coordinator = :staff_coordinator,
                project_manager = :project_manager,
                start_date = :start_date,
                expected_end_date = :expected_end_date,
                actual_end_date = :actual_end_date,
                expected_duration = :expected_duration,
                actual_duration = :actual_duration,
                progress_percentage = :progress_percentage,
                priority = :priority,
                status = :status,
                purpose = :purpose,
                objectives = :objectives,
                scope = :scope,
                description = :description,
                tech_stack = :tech_stack,
                budget = :budget,
                payment_status = :payment_status,
                payment_date = :payment_date,
                remaining_amount = :remaining_amount,
                remaining_payment_date = :remaining_payment_date,
                risks = :risks
             WHERE id = :id",
            [
                'id' => $id,
                'client_id' => $data['client_id'],
                'project_code' => $data['project_code'] ?? null,
                'project_name' => $data['project_name'],
                'project_type' => $data['project_type'],
                'reception_source' => $data['reception_source'] ?? null,
                'director' => $data['director'] ?? null,
                'staff_coordinator' => $data['staff_coordinator'] ?? null,
                'project_manager' => $data['project_manager'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'expected_end_date' => $data['expected_end_date'] ?? null,
                'actual_end_date' => $data['actual_end_date'] ?? null,
                'expected_duration' => $data['expected_duration'] ?? null,
                'actual_duration' => $data['actual_duration'] ?? null,
                'progress_percentage' => $data['progress_percentage'] ?? 0,
                'priority' => $data['priority'] ?? null,
                'status' => $data['status'] ?? 'PLANNED',
                'purpose' => $data['purpose'] ?? null,
                'objectives' => $data['objectives'] ?? null,
                'scope' => $data['scope'] ?? null,
                'description' => $data['description'] ?? null,
                'tech_stack' => $data['tech_stack'] ?? null,
                'budget' => $data['budget'] ?? null,
                'payment_status' => $data['payment_status'] ?? null,
                'payment_date' => $data['payment_date'] ?? null,
                'remaining_amount' => $data['remaining_amount'] ?? null,
                'remaining_payment_date' => $data['remaining_payment_date'] ?? null,
                'risks' => $data['risks'] ?? null
            ]
        );

        return $statement->rowCount() > 0;
    }

    /**
     * Delete a project.
     */
    public function delete(int $id): bool
    {
        $statement = $this->query(
            "DELETE FROM projects
             WHERE id = :id",
            [
                'id' => $id
            ]
        );

        return $statement->rowCount() > 0;
    }

    /**
     * Get projects assigned to a specific user.
     */
    public function getByUser(int $userId): array
    {
        return $this->fetchAll(
            "SELECT DISTINCT
                projects.*,
                clients.client_name AS client_name,
                project_people.role AS my_role
             FROM projects
             INNER JOIN project_people ON project_people.project_id = projects.id
             LEFT JOIN clients ON clients.id = projects.client_id
             WHERE project_people.user_id = :user_id
             ORDER BY projects.created_at DESC",
            [
                'user_id' => $userId
            ]
        );
    }

    /**
     * Get array of project IDs assigned to a user.
     */
    public function getUserProjectIds(int $userId): array
    {
        $rows = $this->fetchAll(
            "SELECT DISTINCT project_id
             FROM project_people
             WHERE user_id = :user_id",
            [
                'user_id' => $userId
            ]
        );

        return array_map(fn($r) => (int) $r['project_id'], $rows);
    }
}