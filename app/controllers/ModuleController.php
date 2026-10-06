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
     * Show modules for a project.
     */
    public function index(): void
    {
        requireLogin();

        $projectId = (int) (
            $_GET['project_id'] ?? 0
        );

        $project = $this->projectModel->findById($projectId);

        if (!$project) {
            http_response_code(404);
            echo 'Project not found.';
            return;
        }

        $modules = $this->moduleModel
            ->getByProject($projectId);

        $this->view('modules/index', [
            'project' => $project,
            'modules' => $modules
        ]);
    }

    /**
     * Show create-module form.
     */
    public function create(): void
    {
        requireLogin();

        $projectId = (int) (
            $_GET['project_id'] ?? 0
        );

        $project = $this->projectModel->findById($projectId);

        if (!$project) {
            http_response_code(404);
            echo 'Project not found.';
            return;
        }

        $this->view('modules/create', [
            'project' => $project
        ]);
    }

    /**
     * Store a module.
     */
    public function store(): void
    {
        requireLogin();

        $data = [
            'project_id' => (int) (
                $_POST['project_id'] ?? 0
            ),
            'module_name' => trim(
                $_POST['module_name'] ?? ''
            ),
            'description' => trim(
                $_POST['description'] ?? ''
            ),
            'start_date' => $_POST['start_date'] ?? null,
            'expected_end_date' =>
                $_POST['expected_end_date'] ?? null,
            'actual_end_date' =>
                $_POST['actual_end_date'] ?? null,
            'status' => $_POST['status'] ?? 'PLANNED',
            'progress_percentage' =>
                $_POST['progress_percentage'] ?? 0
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
                'Module name is required.'
            );

            redirectTo(
                'modules/create?project_id='
                . $data['project_id']
            );
        }

        $this->moduleModel->create($data);

        Session::flash(
            'success',
            'Module created successfully.'
        );

        redirectTo(
            'modules?project_id='
            . $data['project_id']
        );
    }

    /**
     * Show edit form.
     */
    public function edit(): void
    {
        requireLogin();

        $id = (int) ($_GET['id'] ?? 0);

        $module = $this->moduleModel->findById($id);

        if (!$module) {
            http_response_code(404);
            echo 'Module not found.';
            return;
        }

        $this->view('modules/edit', [
            'module' => $module
        ]);
    }

    /**
     * Update a module.
     */
    public function update(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);

        $data = $_POST;

        $data['module_name'] = trim(
            $_POST['module_name'] ?? ''
        );

        $errors = validateRequiredFields(
            $data,
            ['module_name']
        );

        if (!empty($errors)) {
            Session::flash(
                'error',
                'Module name is required.'
            );

            redirectTo('modules/edit?id=' . $id);
        }

        $this->moduleModel->update($id, $data);

        Session::flash(
            'success',
            'Module updated successfully.'
        );

        redirectTo(
            'modules?project_id='
            . (int) ($_POST['project_id'] ?? 0)
        );
    }

    /**
     * Delete a module.
     */
    public function delete(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);
        $projectId = (int) (
            $_POST['project_id'] ?? 0
        );

        $this->moduleModel->delete($id);

        Session::flash(
            'success',
            'Module deleted successfully.'
        );

        redirectTo(
            'modules?project_id=' . $projectId
        );
    }
}