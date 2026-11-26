<?php

class ModuleController extends Controller
{
    private Module $moduleModel;
    private Project $projectModel;

    public function __construct()
    {
        $this->moduleModel = new Module();
        $this->projectModel = new Project();
    }

    /**
     * Show modules.
     */
    public function index(): void
    {
        requireNonTrainee();

        $userId = Auth::id();
        $projectId = (int) ($_GET['project_id'] ?? 0);
        $filter = $_GET['filter'] ?? (isTeamMember() ? 'my' : 'all');
        $projects = $this->projectModel->getAll();

        if ($projectId > 0) {
            $project = $this->projectModel->findById($projectId);
            $modules = $this->moduleModel->getByProject($projectId);
        } elseif (isTeamMember() && $filter === 'my') {
            $project = null;
            $modules = $this->moduleModel->getByUser($userId);
        } else {
            $project = null;
            $modules = $this->moduleModel->getAll();
        }

        $myModulesCount = isTeamMember() ? count($this->moduleModel->getByUser($userId)) : 0;
        $allModulesCount = count($this->moduleModel->getAll());

        $this->view('modules/index', [
            'project' => $project,
            'projects' => $projects,
            'modules' => $modules,
            'filter' => $filter,
            'myModulesCount' => $myModulesCount,
            'allModulesCount' => $allModulesCount,
            'pageTitle' => isTeamMember() && $filter === 'my' ? 'My Assigned Modules' : ($project ? 'Modules: ' . $project['project_name'] : 'All Modules')
        ]);
    }

    /**
     * Show create-module form.
     */
    public function create(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can add modules.');
            redirectTo('modules');
        }

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $project = $projectId > 0 ? $this->projectModel->findById($projectId) : null;
        $projects = $this->projectModel->getAll();

        $this->view('modules/create', [
            'project' => $project,
            'projects' => $projects,
            'pageTitle' => 'Add Module'
        ]);
    }

    /**
     * Store a module.
     */
    public function store(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can add modules.');
            redirectTo('modules');
        }

        $data = [
            'project_id' => (int) ($_POST['project_id'] ?? 0),
            'module_name' => trim($_POST['module_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
            'expected_end_date' => !empty($_POST['expected_end_date']) ? $_POST['expected_end_date'] : null,
            'actual_end_date' => !empty($_POST['actual_end_date']) ? $_POST['actual_end_date'] : null,
            'status' => $_POST['status'] ?? 'PLANNED',
            'progress_percentage' => (float) ($_POST['progress_percentage'] ?? 0)
        ];

        $errors = validateRequiredFields(
            $data,
            [
                'project_id',
                'module_name'
            ]
        );

        if (!empty($errors) || $data['project_id'] <= 0) {
            $_SESSION['old'] = $_POST;
            Session::flash(
                'error',
                'Please select a project and provide a module name.'
            );

            redirectTo('modules/create' . ($data['project_id'] > 0 ? '?project_id=' . $data['project_id'] : ''));
        }

        $this->moduleModel->create($data);

        unset($_SESSION['old']);
        Session::flash(
            'success',
            'Module created successfully.'
        );

        redirectTo('modules?project_id=' . $data['project_id']);
    }

    /**
     * Show a module.
     */
    public function show(): void
    {
        requireNonTrainee();

        $id = (int) ($_GET['id'] ?? 0);

        $module = $this->moduleModel->findById($id);

        if (!$module) {
            Session::flash('error', 'Module not found.');
            redirectTo('modules');
        }

        $tasks = (new Task())->getByModule($id);
        $assignments = (new ModuleAssignment())->getByModule($id);

        $this->view('modules/view', [
            'module' => $module,
            'tasks' => $tasks,
            'assignments' => $assignments,
            'pageTitle' => 'Module: ' . $module['module_name']
        ]);
    }

    /**
     * Show edit form.
     */
    public function edit(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can edit modules.');
            redirectTo('modules');
        }

        $id = (int) ($_GET['id'] ?? 0);

        $module = $this->moduleModel->findById($id);

        if (!$module) {
            Session::flash('error', 'Module not found.');
            redirectTo('modules');
        }

        $projects = $this->projectModel->getAll();

        $this->view('modules/edit', [
            'module' => $module,
            'projects' => $projects,
            'pageTitle' => 'Edit Module'
        ]);
    }

    /**
     * Update a module.
     */
    public function update(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can edit modules.');
            redirectTo('modules');
        }

        $id = (int) ($_POST['id'] ?? 0);

        $data = [
            'project_id' => (int) ($_POST['project_id'] ?? 0),
            'module_name' => trim($_POST['module_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
            'expected_end_date' => !empty($_POST['expected_end_date']) ? $_POST['expected_end_date'] : null,
            'actual_end_date' => !empty($_POST['actual_end_date']) ? $_POST['actual_end_date'] : null,
            'status' => $_POST['status'] ?? 'PLANNED',
            'progress_percentage' => (float) ($_POST['progress_percentage'] ?? 0)
        ];

        $errors = validateRequiredFields(
            $data,
            [
                'project_id',
                'module_name'
            ]
        );

        if (!empty($errors)) {
            Session::flash(
                'error',
                'Please enter the module name.'
            );

            redirectTo('modules/edit?id=' . $id);
        }

        $this->moduleModel->update($id, $data);

        Session::flash(
            'success',
            'Module updated successfully.'
        );

        redirectTo('modules?project_id=' . $data['project_id']);
    }

    /**
     * Delete a module.
     */
    public function delete(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can delete modules.');
            redirectTo('modules');
        }

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $module = $this->moduleModel->findById($id);
        $projectId = $module['project_id'] ?? 0;

        if ($id > 0) {
            try {
                $this->moduleModel->delete($id);
                Session::flash('success', 'Module deleted successfully.');
            } catch (Exception $e) {
                Session::flash('error', 'Cannot delete module with assigned tasks.');
            }
        }

        redirectTo($projectId > 0 ? 'modules?project_id=' . $projectId : 'modules');
    }
}