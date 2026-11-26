<?php

class AccountingController extends Controller
{
    /**
     * Ensure user is Admin or Project Manager.
     */
    private function requireManagerAccess(): void
    {
        requireLogin();
        if (!isManager()) {
            http_response_code(403);
            echo '403 - Access Denied';
            exit;
        }
    }

    /**
     * Show Accounting (Income & Expense) page.
     */
    public function index(): void
    {
        $this->requireManagerAccess();

        $filters = [
            'type' => trim($_GET['type'] ?? ''),
            'header_id' => trim($_GET['header_id'] ?? ''),
            'from_date' => trim($_GET['from_date'] ?? ''),
            'to_date' => trim($_GET['to_date'] ?? '')
        ];

        $txModel = new AccountTransaction();
        $transactions = $txModel->getFiltered($filters);
        $summary = $txModel->getSummary($filters);
        $headers = (new AccountHeader())->getAll();

        $db = Database::getConnection();
        $projects = $db->query("SELECT id, project_code, project_name FROM projects ORDER BY project_name ASC")->fetchAll();

        $this->view('accounting/index', [
            'pageTitle' => 'Accounting (Income & Expense)',
            'transactions' => $transactions,
            'summary' => $summary,
            'headers' => $headers,
            'projects' => $projects,
            'filters' => $filters
        ]);
    }

    /**
     * Store a new income/expense transaction.
     */
    public function store(): void
    {
        $this->requireManagerAccess();

        $headerId = (int) ($_POST['header_id'] ?? 0);
        $amount = (float) ($_POST['amount'] ?? 0);
        $transactionDate = trim($_POST['transaction_date'] ?? date('Y-m-d'));
        $projectId = (int) ($_POST['project_id'] ?? 0);
        $referenceNo = trim($_POST['reference_no'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $header = (new AccountHeader())->findById($headerId);
        if (!$header) {
            Session::flash('error', 'Please select a valid account header.');
            redirectTo('accounting');
        }

        if ($amount <= 0) {
            Session::flash('error', 'Amount must be greater than zero.');
            redirectTo('accounting');
        }

        if ($transactionDate === '') {
            Session::flash('error', 'Please provide a transaction date.');
            redirectTo('accounting');
        }

        (new AccountTransaction())->create([
            'header_id' => $headerId,
            'type' => $header['type'],
            'amount' => $amount,
            'transaction_date' => $transactionDate,
            'project_id' => $projectId > 0 ? $projectId : null,
            'reference_no' => $referenceNo !== '' ? $referenceNo : null,
            'description' => $description !== '' ? $description : null,
            'created_by' => currentUserId()
        ]);

        Session::flash('success', 'Transaction recorded successfully under ' . $header['name'] . ' (' . $header['type'] . ').');
        redirectTo('accounting');
    }

    /**
     * Delete a transaction.
     */
    public function delete(): void
    {
        $this->requireManagerAccess();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            Session::flash('error', 'Invalid transaction ID.');
            redirectTo('accounting');
        }

        (new AccountTransaction())->delete($id);
        Session::flash('success', 'Transaction deleted.');
        redirectTo('accounting');
    }
}
