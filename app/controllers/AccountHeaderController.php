<?php

class AccountHeaderController extends Controller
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
     * Show Account Headers management page.
     */
    public function index(): void
    {
        $this->requireManagerAccess();

        $headers = (new AccountHeader())->getAll();

        $this->view('account-headers/index', [
            'pageTitle' => 'Account Headers',
            'headers' => $headers
        ]);
    }

    /**
     * Store a new account header.
     */
    public function store(): void
    {
        $this->requireManagerAccess();

        $name = trim($_POST['name'] ?? '');
        $type = trim($_POST['type'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '' || !in_array($type, ['INCOME', 'EXPENSE'], true)) {
            Session::flash('error', 'Please enter a header name and select Income or Expense.');
            redirectTo('account-headers');
        }

        $model = new AccountHeader();
        if ($model->findByName($name)) {
            Session::flash('error', 'An account header with this name already exists.');
            redirectTo('account-headers');
        }

        $model->create([
            'name' => $name,
            'type' => $type,
            'description' => $description !== '' ? $description : null,
            'created_by' => currentUserId()
        ]);

        Session::flash('success', 'Account header added successfully.');
        redirectTo('account-headers');
    }

    /**
     * Update an account header.
     */
    public function update(): void
    {
        $this->requireManagerAccess();

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $type = trim($_POST['type'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($id <= 0 || $name === '' || !in_array($type, ['INCOME', 'EXPENSE'], true)) {
            Session::flash('error', 'Invalid header details.');
            redirectTo('account-headers');
        }

        $model = new AccountHeader();
        $existing = $model->findByName($name);
        if ($existing && (int) $existing['id'] !== $id) {
            Session::flash('error', 'Another account header already uses that name.');
            redirectTo('account-headers');
        }

        $model->update($id, [
            'name' => $name,
            'type' => $type,
            'description' => $description !== '' ? $description : null
        ]);

        Session::flash('success', 'Account header updated successfully.');
        redirectTo('account-headers');
    }

    /**
     * Delete an account header if unused.
     */
    public function delete(): void
    {
        $this->requireManagerAccess();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            Session::flash('error', 'Invalid header ID.');
            redirectTo('account-headers');
        }

        try {
            (new AccountHeader())->delete($id);
            Session::flash('success', 'Account header deleted.');
        } catch (Throwable $e) {
            Session::flash('error', 'Cannot delete this header because it is used by existing accounting transactions.');
        }

        redirectTo('account-headers');
    }
}
