<?php

class ProjectController extends Controller
{
    private Project $projectModel;
    private Client $clientModel;

    public function __construct()
    {
        $this->projectModel = new Project();
        $this->clientModel = new Client();
    }

    /**
     * Show all projects.
     */
    public function index(): void
    {
        requireLogin();

        $projects = $this->projectModel->getAll();

        $this->view('projects/index', [
            'projects' => $projects
        ]);
    }

    /**
     * Show create-project form.
     */
    public function create(): void
    {
        requireLogin();

        $clients = $this->clientModel->getAll();

        $this->view('projects/create', [
            'clients' => $clients
        ]);
    }

    /**
     * Store a new project.
     */
    public function store(): void
    {
        requireLogin();

        $data = [
            'client_id' => (int) ($_POST['client_id'] ?? 0),
            'project_code' => trim(
                $_POST['project_code'] ?? ''
            ),
            'project_name' => trim(
                $_POST['project_name'] ?? ''
            ),
            'project_type' => $_POST['project_type'] ?? 'ACTIVE',
            'reception_source' => trim(
                $_POST['reception_source'] ?? ''
            ),
            'director' => trim(
                $_POST['director'] ?? ''
            ),
            'staff_coordinator' => trim(
                $_POST['staff_coordinator'] ?? ''
            ),
            'project_manager' => trim(
                $_POST['project_manager'] ?? ''
            ),
            'start_date' => $_POST['start_date'] ?? null,
            'expected_end_date' =>
                $_POST['expected_end_date'] ?? null,
            'actual_end_date' =>
                $_POST['actual_end_date'] ?? null,
            'expected_duration' =>
                $_POST['expected_duration'] ?? null,
            'actual_duration' =>
                $_POST['actual_duration'] ?? null,
            'progress_percentage' =>
                $_POST['progress_percentage'] ?? 0,
            'priority' => $_POST['priority'] ?? null,
            'status' => $_POST['status'] ?? 'PLANNED',
            'purpose' => trim(
                $_POST['purpose'] ?? ''
            ),
            'objectives' => trim(
                $_POST['objectives'] ?? ''
            ),
            'scope' => trim(
                $_POST['scope'] ?? ''
            ),
            'description' => trim(
                $_POST['description'] ?? ''
            ),
            'tech_stack' => trim(
                $_POST['tech_stack'] ?? ''
            ),
            'budget' => $_POST['budget'] ?? null,
            'payment_status' =>
                $_POST['payment_status'] ?? null,
            'risks' => trim(
                $_POST['risks'] ?? ''
            )
        ];

        $errors = validateRequiredFields(
            $data,
            [
                'client_id',
                'project_name',
                'project_type'
            ]
        );

        if (!empty($errors)) {
            Session::flash(
                'error',
                'Please complete the required project fields.'
            );

            redirectTo('projects/create');
        }

        /*
         * Historical projects should normally be completed.
         * Their progress is normally 100%.
         */
        if ($data['project_type'] === 'PAST') {
            $data['status'] = 'COMPLETED';
            $data['progress_percentage'] = 100;
        }

        $this->projectModel->create($data);

        Session::flash(
            'success',
            'Project created successfully.'
        );

        redirectTo('projects');
    }

    /**
     * Show a project.
     */
    public function view(): void
    {
        requireLogin();

        $id = (int) ($_GET['id'] ?? 0);

        $project = $this->projectModel->findById($id);

        if (!$project) {
            http_response_code(404);
            echo 'Project not found.';
            return;
        }

        $this->view('projects/view', [
            'project' => $project
        ]);
    }

    /**
     * Show edit form.
     */
    public function edit(): void
    {
        requireLogin();

        $id = (int) ($_GET['id'] ?? 0);

        $project = $this->projectModel->findById($id);

        if (!$project) {
            http_response_code(404);
            echo 'Project not found.';
            return;
        }

        $clients = $this->clientModel->getAll();

        $this->view('projects/edit', [
            'project' => $project,
            'clients' => $clients
        ]);
    }

    /**
     * Update a project.
     */
    public function update(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);

        $data = $_POST;

        $data['client_id'] = (int) (
            $_POST['client_id'] ?? 0
        );

        $data['project_name'] = trim(
            $_POST['project_name'] ?? ''
        );

        $data['project_type'] =
            $_POST['project_type'] ?? 'ACTIVE';

        if ($data['project_type'] === 'PAST') {
            $data['status'] = 'COMPLETED';
            $data['progress_percentage'] = 100;
        }

        $errors = validateRequiredFields(
            $data,
            [
                'client_id',
                'project_name',
                'project_type'
            ]
        );

        if (!empty($errors)) {
            Session::flash(
                'error',
                'Please complete the required project fields.'
            );

            redirectTo('projects/edit?id=' . $id);
        }

        $this->projectModel->update($id, $data);

        Session::flash(
            'success',
            'Project updated successfully.'
        );

        redirectTo('projects');
    }

    /**
     * Delete a project.
     */
    public function delete(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);

        $this->projectModel->delete($id);

        Session::flash(
            'success',
            'Project deleted successfully.'
        );

        redirectTo('projects');
    }
}