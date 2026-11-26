<?php

class AccountTransaction extends Model
{
    /**
     * Get all transactions with optional filters.
     */
    public function getFiltered(array $filters = []): array
    {
        $sql = "SELECT t.*, h.name AS header_name, p.project_name, u.name AS creator_name
                FROM account_transactions t
                INNER JOIN account_headers h ON h.id = t.header_id
                LEFT JOIN projects p ON p.id = t.project_id
                LEFT JOIN users u ON u.id = t.created_by
                WHERE 1=1";
        $params = [];

        if (!empty($filters['type']) && in_array($filters['type'], ['INCOME', 'EXPENSE'], true)) {
            $sql .= " AND t.type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['header_id'])) {
            $sql .= " AND t.header_id = :header_id";
            $params['header_id'] = (int) $filters['header_id'];
        }

        if (!empty($filters['from_date'])) {
            $sql .= " AND t.transaction_date >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }

        if (!empty($filters['to_date'])) {
            $sql .= " AND t.transaction_date <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        $sql .= " ORDER BY t.transaction_date DESC, t.id DESC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Get summary totals (income, expense, net) matching filters.
     */
    public function getSummary(array $filters = []): array
    {
        $sql = "SELECT
                    COALESCE(SUM(CASE WHEN t.type = 'INCOME' THEN t.amount ELSE 0 END), 0) AS total_income,
                    COALESCE(SUM(CASE WHEN t.type = 'EXPENSE' THEN t.amount ELSE 0 END), 0) AS total_expense
                FROM account_transactions t
                WHERE 1=1";
        $params = [];

        if (!empty($filters['type']) && in_array($filters['type'], ['INCOME', 'EXPENSE'], true)) {
            $sql .= " AND t.type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['header_id'])) {
            $sql .= " AND t.header_id = :header_id";
            $params['header_id'] = (int) $filters['header_id'];
        }

        if (!empty($filters['from_date'])) {
            $sql .= " AND t.transaction_date >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }

        if (!empty($filters['to_date'])) {
            $sql .= " AND t.transaction_date <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        $row = $this->fetch($sql, $params) ?? ['total_income' => 0, 'total_expense' => 0];
        $income = (float) ($row['total_income'] ?? 0);
        $expense = (float) ($row['total_expense'] ?? 0);

        return [
            'total_income' => $income,
            'total_expense' => $expense,
            'net_balance' => $income - $expense
        ];
    }

    /**
     * Create a new transaction.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO account_transactions
             (header_id, type, amount, transaction_date, project_id, description, reference_no, created_by)
             VALUES
             (:header_id, :type, :amount, :transaction_date, :project_id, :description, :reference_no, :created_by)",
            [
                'header_id' => $data['header_id'],
                'type' => $data['type'],
                'amount' => $data['amount'],
                'transaction_date' => $data['transaction_date'],
                'project_id' => $data['project_id'] ?? null,
                'description' => $data['description'] ?? null,
                'reference_no' => $data['reference_no'] ?? null,
                'created_by' => $data['created_by'] ?? null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Delete a transaction.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->query(
            "DELETE FROM account_transactions WHERE id = :id",
            ['id' => $id]
        );

        return $stmt->rowCount() > 0;
    }
}
