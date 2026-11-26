<?php

class ClientController extends Controller
{
    private Client $clientModel;
    private Project $projectModel;

    public function __construct()
    {
        $this->clientModel = new Client();
        $this->projectModel = new Project();
    }

    /**
     * Show all clients.
     */
    public function index(): void
    {
        requireNonTrainee();

        if (isTeamMember()) {
            Session::flash('error', 'Access Denied: Team members do not have access to client directory.');
            redirectTo('dashboard');
        }

        $clients = $this->clientModel->getAll();

        $this->view('clients/index', [
            'clients' => $clients,
            'pageTitle' => 'Clients'
        ]);
    }

    /**
     * Show create client form.
     */
    public function create(): void
    {
        requireNonTrainee();

        if (!isAdmin()) {
            Session::flash('error', 'Access Denied: Only administrators can create client accounts.');
            redirectTo('clients');
        }

        $this->view('clients/create', [
            'pageTitle' => 'Add Client'
        ]);
    }

    /**
     * Store new client.
     */
    public function store(): void
    {
        requireNonTrainee();

        if (!isAdmin()) {
            Session::flash('error', 'Access Denied: Only administrators can create client accounts.');
            redirectTo('clients');
        }

        $clientName = trim($_POST['client_name'] ?? '');
        $contactPerson = trim($_POST['contact_person'] ?? '');
        $phone = trim($_POST['phone'] ?? $_POST['contact_phone'] ?? '');
        $email = trim($_POST['email'] ?? $_POST['contact_email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($clientName === '') {
            $_SESSION['old'] = $_POST;
            Session::flash('error', 'Client name is required.');
            redirectTo('clients/create');
        }

        if ($email !== '' && !isValidEmail($email)) {
            $_SESSION['old'] = $_POST;
            Session::flash('error', 'Please enter a valid email address.');
            redirectTo('clients/create');
        }

        $this->clientModel->create([
            'client_name' => $clientName,
            'contact_person' => $contactPerson,
            'contact_phone' => $phone,
            'phone' => $phone,
            'contact_email' => $email,
            'email' => $email,
            'address' => $address
        ]);

        unset($_SESSION['old']);
        Session::flash('success', 'Client created successfully.');
        redirectTo('clients');
    }

    /**
     * View client details.
     */
    public function show(): void
    {
        requireNonTrainee();

        $id = (int) ($_GET['id'] ?? 0);
        $client = $this->clientModel->findById($id);

        if (!$client) {
            Session::flash('error', 'Client not found.');
            redirectTo('clients');
        }

        $allProjects = $this->projectModel->getAll();
        $clientProjects = array_values(array_filter($allProjects, function ($p) use ($id) {
            return (int) ($p['client_id'] ?? 0) === $id;
        }));

        $this->view('clients/view', [
            'client' => $client,
            'projects' => $clientProjects,
            'pageTitle' => 'Client: ' . $client['client_name']
        ]);
    }

    /**
     * Edit client.
     */
    public function edit(): void
    {
        requireNonTrainee();

        if (!isAdmin()) {
            Session::flash('error', 'Access Denied: Only administrators can edit client accounts.');
            redirectTo('clients');
        }

        $id = (int) ($_GET['id'] ?? 0);
        $client = $this->clientModel->findById($id);

        if (!$client) {
            Session::flash('error', 'Client not found.');
            redirectTo('clients');
        }

        $this->view('clients/edit', [
            'client' => $client,
            'pageTitle' => 'Edit Client'
        ]);
    }

    /**
     * Update client.
     */
    public function update(): void
    {
        requireNonTrainee();

        if (!isAdmin()) {
            Session::flash('error', 'Access Denied: Only administrators can edit client accounts.');
            redirectTo('clients');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $client = $this->clientModel->findById($id);

        if (!$client) {
            Session::flash('error', 'Client not found.');
            redirectTo('clients');
        }

        $clientName = trim($_POST['client_name'] ?? '');
        $contactPerson = trim($_POST['contact_person'] ?? '');
        $phone = trim($_POST['phone'] ?? $_POST['contact_phone'] ?? '');
        $email = trim($_POST['email'] ?? $_POST['contact_email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($clientName === '') {
            Session::flash('error', 'Client name is required.');
            redirectTo('clients/edit?id=' . $id);
        }

        if ($email !== '' && !isValidEmail($email)) {
            Session::flash('error', 'Please enter a valid email address.');
            redirectTo('clients/edit?id=' . $id);
        }

        $this->clientModel->update($id, [
            'client_name' => $clientName,
            'contact_person' => $contactPerson,
            'contact_phone' => $phone,
            'phone' => $phone,
            'contact_email' => $email,
            'email' => $email,
            'address' => $address
        ]);

        Session::flash('success', 'Client updated successfully.');
        redirectTo('clients');
    }

    /**
     * Delete client.
     */
    public function delete(): void
    {
        requireNonTrainee();

        if (!isAdmin()) {
            Session::flash('error', 'Access Denied: Only administrators can delete clients.');
            redirectTo('clients');
        }

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

        if ($id > 0) {
            try {
                $this->clientModel->delete($id);
                Session::flash('success', 'Client deleted successfully.');
            } catch (Exception $e) {
                Session::flash('error', 'Cannot delete client with linked projects.');
            }
        }

        redirectTo('clients');
    }
}