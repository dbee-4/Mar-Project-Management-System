<?php

class BugReport extends Model
{
    /**
     * Get filtered bug/QA sheet entries with joined project and user names.
     */
    public function getFiltered(array $filters = []): array
    {
        $sql = "SELECT b.*,
                       p.project_name,
                       p.project_code,
                       tb.name AS tested_by_name,
                       rt.name AS reported_to_name,
                       fb.name AS fixed_by_name
                FROM bug_reports b
                LEFT JOIN projects p ON p.id = b.project_id
                LEFT JOIN users tb ON tb.id = b.tested_by_id
                LEFT JOIN users rt ON rt.id = b.reported_to_id
                LEFT JOIN users fb ON fb.id = b.fixed_by_id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['project_id'])) {
            $sql .= " AND b.project_id = :project_id";
            $params['project_id'] = (int) $filters['project_id'];
        }

        if (!empty($filters['execution_status']) && in_array($filters['execution_status'], ['PASS', 'FAIL'], true)) {
            $sql .= " AND b.execution_status = :execution_status";
            $params['execution_status'] = $filters['execution_status'];
        }

        if (!empty($filters['bug_severity']) && in_array($filters['bug_severity'], ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'], true)) {
            $sql .= " AND b.bug_severity = :bug_severity";
            $params['bug_severity'] = $filters['bug_severity'];
        }

        if (!empty($filters['bug_priority']) && in_array($filters['bug_priority'], ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'], true)) {
            $sql .= " AND b.bug_priority = :bug_priority";
            $params['bug_priority'] = $filters['bug_priority'];
        }

        if (!empty($filters['reported_to_id'])) {
            $sql .= " AND b.reported_to_id = :reported_to_id";
            $params['reported_to_id'] = (int) $filters['reported_to_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (b.module_name LIKE :search OR b.page_name LIKE :search OR b.actual_results LIKE :search OR b.remarks LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY b.id DESC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Find a single bug report by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT b.*, p.project_name
             FROM bug_reports b
             LEFT JOIN projects p ON p.id = b.project_id
             WHERE b.id = :id
             LIMIT 1",
            ['id' => $id]
        );
    }

    /**
     * Create a new bug/QA sheet entry.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO bug_reports
             (project_id, module_name, page_name, input_data, expected_results, actual_results,
              execution_status, bug_severity, bug_priority, tested_by_id, reported_to_id, fixed_by_id, remarks, created_by)
             VALUES
             (:project_id, :module_name, :page_name, :input_data, :expected_results, :actual_results,
              :execution_status, :bug_severity, :bug_priority, :tested_by_id, :reported_to_id, :fixed_by_id, :remarks, :created_by)",
            [
                'project_id' => $data['project_id'] ?? null,
                'module_name' => $data['module_name'],
                'page_name' => $data['page_name'],
                'input_data' => $data['input_data'] ?? null,
                'expected_results' => $data['expected_results'],
                'actual_results' => $data['actual_results'],
                'execution_status' => $data['execution_status'],
                'bug_severity' => $data['bug_severity'],
                'bug_priority' => $data['bug_priority'],
                'tested_by_id' => $data['tested_by_id'] ?? null,
                'reported_to_id' => $data['reported_to_id'] ?? null,
                'fixed_by_id' => $data['fixed_by_id'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'created_by' => $data['created_by'] ?? null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Update an existing bug/QA sheet entry.
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->query(
            "UPDATE bug_reports
             SET project_id = :project_id,
                 module_name = :module_name,
                 page_name = :page_name,
                 input_data = :input_data,
                 expected_results = :expected_results,
                 actual_results = :actual_results,
                 execution_status = :execution_status,
                 bug_severity = :bug_severity,
                 bug_priority = :bug_priority,
                 tested_by_id = :tested_by_id,
                 reported_to_id = :reported_to_id,
                 fixed_by_id = :fixed_by_id,
                 remarks = :remarks
             WHERE id = :id",
            [
                'id' => $id,
                'project_id' => $data['project_id'] ?? null,
                'module_name' => $data['module_name'],
                'page_name' => $data['page_name'],
                'input_data' => $data['input_data'] ?? null,
                'expected_results' => $data['expected_results'],
                'actual_results' => $data['actual_results'],
                'execution_status' => $data['execution_status'],
                'bug_severity' => $data['bug_severity'],
                'bug_priority' => $data['bug_priority'],
                'tested_by_id' => $data['tested_by_id'] ?? null,
                'reported_to_id' => $data['reported_to_id'] ?? null,
                'fixed_by_id' => $data['fixed_by_id'] ?? null,
                'remarks' => $data['remarks'] ?? null
            ]
        );

        return $stmt->rowCount() >= 0;
    }

    /**
     * Delete a bug/QA sheet entry.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->query(
            "DELETE FROM bug_reports WHERE id = :id",
            ['id' => $id]
        );

        return $stmt->rowCount() > 0;
    }
}
