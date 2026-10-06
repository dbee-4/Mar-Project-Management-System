<?php

class ModuleAssignmentController extends Controller
{
    private ModuleAssignment $assignmentModel;
    private Module $moduleModel;
    private ProjectPerson $projectPersonModel;

    public function __construct()
    {
        $this->assignmentModel = new ModuleAssignment();
        $this->moduleModel = new Module();
        $this->projectPersonModel = new ProjectPerson();
    }

    /**
     * Show people assigned to a module.
     */
    public function index(): void
    {
        requireLogin();

        $moduleId = (int) (
            $_GET['module_id'] ?? 0
        );

        $module = $this->moduleModel->findById($moduleId);

        if (!$module) {
            http_response_code(404);
            echo 'Module not found.';
            return;
        }

        $assignments = $this->assignmentModel
            ->getByModule($moduleId);

        $people = $this->projectPersonModel
            ->getByProject($module['project_id']);

        $this->view('module-assignments/index', [
            'module' => $module,
            'assignments' => $assignments,
            'people' => $people
        ]);
    }

    /**
     * Assign a project person to a module.
     */
    public function store(): void
    {
        requireLogin();

        $data = [
            'module_id' => (int) (
                $_POST['module_id'] ?? 0
            ),
            'project_person_id' => (int) (
                $_POST['project_person_id'] ?? 0
            ),
            'responsibility' => trim(
                $_POST['responsibility'] ?? ''
            ),
            'assigned_at' =>
                $_POST['assigned_at'] ?? null,
            'removed_at' =>
                $_POST['removed_at'] ?? null
        ];

        if (
            $data['module_id'] <= 0
            || $data['project_person_id'] <= 0
        ) {
            Session::flash(
                'error',
                'Please select a project member.'
            );

            redirectTo(
                'module-assignments?module_id='
                . $data['module_id']
            );
        }

        $this->assignmentModel->create($data);

        Session::flash(
            'success',
            'Member assigned to module.'
        );

        redirectTo(
            'module-assignments?module_id='
            . $data['module_id']
        );
    }

    /**
     * Remove a module assignment.
     */
    public function delete(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);
        $moduleId = (int) (
            $_POST['module_id'] ?? 0
        );

        $this->assignmentModel->delete($id);

        Session::flash(
            'success',
            'Module assignment removed.'
        );

        redirectTo(
            'module-assignments?module_id='
            . $moduleId
        );
    }
}