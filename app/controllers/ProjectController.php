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
        requireNonTrainee();

        $userId = Auth::id();
        $userProjectIds = isTeamMember() ? $this->projectModel->getUserProjectIds($userId) : [];
        $filter = $_GET['filter'] ?? (isTeamMember() ? 'my' : 'all');

        if (isTeamMember() && $filter === 'my') {
            $projects = $this->projectModel->getByUser($userId);
        } else {
            $projects = $this->projectModel->getAll();
        }

        $myProjectsCount = isTeamMember() ? count($this->projectModel->getByUser($userId)) : 0;
        $allProjectsCount = count($this->projectModel->getAll());

        $this->view('projects/index', [
            'projects' => $projects,
            'filter' => $filter,
            'userProjectIds' => $userProjectIds,
            'myProjectsCount' => $myProjectsCount,
            'allProjectsCount' => $allProjectsCount,
            'pageTitle' => isTeamMember() && $filter === 'my' ? 'My Assigned Projects' : 'Projects Portfolio'
        ]);
    }

    /**
     * Show create-project form.
     */
    public function create(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can create new projects.');
            redirectTo('projects');
        }

        $clients = $this->clientModel->getAll();
        $userModel = new User();
        $users = $userModel->getActiveUsers();

        $this->view('projects/create', [
            'clients' => $clients,
            'users' => $users,
            'pageTitle' => 'Add Project'
        ]);
    }

    /**
     * Store a new project.
     */
    public function store(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can create new projects.');
            redirectTo('projects');
        }

        $projectType = $_POST['project_type'] ?? 'ACTIVE';
        if ($projectType === 'FUTURE') {
            $projectType = 'ACTIVE';
        }

        $data = [
            'client_id' => (int) ($_POST['client_id'] ?? 0),
            'project_code' => trim($_POST['project_code'] ?? ''),
            'project_name' => trim($_POST['project_name'] ?? ''),
            'project_type' => $projectType,
            'reception_source' => trim($_POST['reception_source'] ?? ''),
            'director' => trim($_POST['director'] ?? ''),
            'staff_coordinator' => trim($_POST['staff_coordinator'] ?? ''),
            'project_manager' => trim($_POST['project_manager'] ?? ''),
            'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
            'expected_end_date' => !empty($_POST['expected_end_date']) ? $_POST['expected_end_date'] : null,
            'actual_end_date' => !empty($_POST['actual_end_date']) ? $_POST['actual_end_date'] : null,
            'expected_duration' => !empty($_POST['expected_duration']) ? (int) $_POST['expected_duration'] : null,
            'actual_duration' => !empty($_POST['actual_duration']) ? (int) $_POST['actual_duration'] : null,
            'progress_percentage' => (float) ($_POST['progress_percentage'] ?? 0),
            'priority' => !empty($_POST['priority']) ? $_POST['priority'] : null,
            'status' => $_POST['status'] ?? 'PLANNED',
            'purpose' => trim($_POST['purpose'] ?? ''),
            'objectives' => trim($_POST['objectives'] ?? ''),
            'scope' => trim($_POST['scope'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'tech_stack' => trim($_POST['tech_stack'] ?? ''),
            'budget' => !empty($_POST['budget']) ? (float) $_POST['budget'] : null,
            'payment_status' => !empty($_POST['payment_status']) ? $_POST['payment_status'] : 'PENDING',
            'payment_date' => !empty($_POST['payment_date']) ? $_POST['payment_date'] : null,
            'remaining_amount' => (isset($_POST['remaining_amount']) && $_POST['remaining_amount'] !== '') ? (float) $_POST['remaining_amount'] : null,
            'remaining_payment_date' => !empty($_POST['remaining_payment_date']) ? $_POST['remaining_payment_date'] : null,
            'risks' => trim($_POST['risks'] ?? '')
        ];

        // Payment logic & status handling based on payment_status
        $paymentStatus = $data['payment_status'];
        if ($paymentStatus === 'PAID') {
            $data['remaining_amount'] = 0.00;
            $data['remaining_payment_date'] = null;
        } elseif ($paymentStatus === 'PENDING' || $paymentStatus === 'NOT_APPLICABLE') {
            $data['payment_date'] = null;
            $data['remaining_amount'] = null;
            $data['remaining_payment_date'] = null;
        }

        $errors = validateRequiredFields(
            $data,
            [
                'client_id',
                'project_name',
                'project_type'
            ]
        );

        // Specific payment status validation rules
        if ($paymentStatus === 'PARTIAL') {
            if (empty($data['payment_date'])) {
                $errors[] = 'Payment date is required when payment status is Partial.';
            }
            if ($data['remaining_amount'] === null) {
                $errors[] = 'Remaining amount is required when payment status is Partial.';
            }
            if (empty($data['remaining_payment_date'])) {
                $errors[] = 'Remaining payment date is required when payment status is Partial.';
            }
        } elseif ($paymentStatus === 'PAID') {
            if (empty($data['payment_date'])) {
                $errors[] = 'Payment date is required when payment status is Paid.';
            }
        }

        if ($data['remaining_amount'] !== null) {
            if ($data['remaining_amount'] < 0) {
                $errors[] = 'Remaining amount cannot be negative.';
            }
            if ($data['budget'] !== null && $data['remaining_amount'] > $data['budget']) {
                $errors[] = 'Remaining amount cannot exceed the total project budget.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['old'] = $_POST;
            Session::flash(
                'error',
                implode(' ', $errors)
            );

            redirectTo('projects/create');
        }

        if ($data['project_type'] === 'PAST') {
            $data['status'] = 'COMPLETED';
            $data['progress_percentage'] = 100;
        }

        $this->projectModel->create($data);

        unset($_SESSION['old']);
        Session::flash(
            'success',
            'Project created successfully.'
        );

        redirectTo('projects');
    }

    /**
     * Show a project.
     */
    public function show(): void
    {
        requireNonTrainee();

        $id = (int) ($_GET['id'] ?? 0);

        $project = $this->projectModel->findById($id);

        if (!$project) {
            Session::flash('error', 'Project not found.');
            redirectTo('projects');
        }

        $people = (new ProjectPerson())->getByProject($id);
        $modules = (new Module())->getByProject($id);
        $documents = (new Document())->getByProject($id);

        $this->view('projects/view', [
            'project' => $project,
            'people' => $people,
            'modules' => $modules,
            'documents' => $documents,
            'pageTitle' => 'Project: ' . $project['project_name']
        ]);
    }

    /**
     * Show edit form.
     */
    public function edit(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can edit projects.');
            redirectTo('projects');
        }

        $id = (int) ($_GET['id'] ?? 0);

        $project = $this->projectModel->findById($id);

        if (!$project) {
            Session::flash('error', 'Project not found.');
            redirectTo('projects');
        }

        $clients = $this->clientModel->getAll();
        $userModel = new User();
        $users = $userModel->getActiveUsers();

        $this->view('projects/edit', [
            'project' => $project,
            'clients' => $clients,
            'users' => $users,
            'pageTitle' => 'Edit Project'
        ]);
    }

    /**
     * Update a project.
     */
    public function update(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can edit projects.');
            redirectTo('projects');
        }

        $id = (int) ($_POST['id'] ?? 0);

        $projectType = $_POST['project_type'] ?? 'ACTIVE';
        if ($projectType === 'FUTURE') {
            $projectType = 'ACTIVE';
        }

        $data = [
            'client_id' => (int) ($_POST['client_id'] ?? 0),
            'project_code' => trim($_POST['project_code'] ?? ''),
            'project_name' => trim($_POST['project_name'] ?? ''),
            'project_type' => $projectType,
            'reception_source' => trim($_POST['reception_source'] ?? ''),
            'director' => trim($_POST['director'] ?? ''),
            'staff_coordinator' => trim($_POST['staff_coordinator'] ?? ''),
            'project_manager' => trim($_POST['project_manager'] ?? ''),
            'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
            'expected_end_date' => !empty($_POST['expected_end_date']) ? $_POST['expected_end_date'] : null,
            'actual_end_date' => !empty($_POST['actual_end_date']) ? $_POST['actual_end_date'] : null,
            'expected_duration' => !empty($_POST['expected_duration']) ? (int) $_POST['expected_duration'] : null,
            'actual_duration' => !empty($_POST['actual_duration']) ? (int) $_POST['actual_duration'] : null,
            'progress_percentage' => (float) ($_POST['progress_percentage'] ?? 0),
            'priority' => !empty($_POST['priority']) ? $_POST['priority'] : null,
            'status' => $_POST['status'] ?? 'PLANNED',
            'purpose' => trim($_POST['purpose'] ?? ''),
            'objectives' => trim($_POST['objectives'] ?? ''),
            'scope' => trim($_POST['scope'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'tech_stack' => trim($_POST['tech_stack'] ?? ''),
            'budget' => !empty($_POST['budget']) ? (float) $_POST['budget'] : null,
            'payment_status' => !empty($_POST['payment_status']) ? $_POST['payment_status'] : 'PENDING',
            'payment_date' => !empty($_POST['payment_date']) ? $_POST['payment_date'] : null,
            'remaining_amount' => (isset($_POST['remaining_amount']) && $_POST['remaining_amount'] !== '') ? (float) $_POST['remaining_amount'] : null,
            'remaining_payment_date' => !empty($_POST['remaining_payment_date']) ? $_POST['remaining_payment_date'] : null,
            'risks' => trim($_POST['risks'] ?? '')
        ];

        // Payment logic & status handling based on payment_status
        $paymentStatus = $data['payment_status'];
        if ($paymentStatus === 'PAID') {
            $data['remaining_amount'] = 0.00;
            $data['remaining_payment_date'] = null;
        } elseif ($paymentStatus === 'PENDING' || $paymentStatus === 'NOT_APPLICABLE') {
            $data['payment_date'] = null;
            $data['remaining_amount'] = null;
            $data['remaining_payment_date'] = null;
        }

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

        // Specific payment status validation rules
        if ($paymentStatus === 'PARTIAL') {
            if (empty($data['payment_date'])) {
                $errors[] = 'Payment date is required when payment status is Partial.';
            }
            if ($data['remaining_amount'] === null) {
                $errors[] = 'Remaining amount is required when payment status is Partial.';
            }
            if (empty($data['remaining_payment_date'])) {
                $errors[] = 'Remaining payment date is required when payment status is Partial.';
            }
        } elseif ($paymentStatus === 'PAID') {
            if (empty($data['payment_date'])) {
                $errors[] = 'Payment date is required when payment status is Paid.';
            }
        }

        if ($data['remaining_amount'] !== null) {
            if ($data['remaining_amount'] < 0) {
                $errors[] = 'Remaining amount cannot be negative.';
            }
            if ($data['budget'] !== null && $data['remaining_amount'] > $data['budget']) {
                $errors[] = 'Remaining amount cannot exceed the total project budget.';
            }
        }

        if (!empty($errors)) {
            Session::flash(
                'error',
                implode(' ', $errors)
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
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can delete projects.');
            redirectTo('projects');
        }

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

        if ($id > 0) {
            try {
                $this->projectModel->delete($id);
                Session::flash(
                    'success',
                    'Project deleted successfully.'
                );
            } catch (Exception $e) {
                Session::flash(
                    'error',
                    'Cannot delete project with associated modules or tasks.'
                );
            }
        }

        redirectTo('projects');
    }
}