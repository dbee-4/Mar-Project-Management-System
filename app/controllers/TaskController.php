<?php

class TaskController extends Controller
{
    private Task $taskModel;
    private Module $moduleModel;
    private ModuleAssignment $assignmentModel;

    public function __construct()
    {
        $this->taskModel = new Task();
        $this->moduleModel = new Module();
        $this->assignmentModel = new ModuleAssignment();
    }

    /**
     * Show tasks for a module.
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

        $tasks = $this->taskModel
            ->getByModule($moduleId);

        $assignments = $this->assignmentModel
            ->getByModule($moduleId);

        $this->view('tasks/index', [
            'module' => $module,
            'tasks' => $tasks,
            'assignments' => $assignments
        ]);
    }

    /**
     * Show create-task form.
     */
    public function create(): void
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

        $this->view('tasks/create', [
            'module' => $module,
            'assignments' => $assignments
        ]);
    }

    /**
     * Store a task.
     */
    public function store(): void
    {
        requireLogin();

        $data = [
            'module_id' => (int) (
                $_POST['module_id'] ?? 0
            ),
            'module_assignment_id' =>
                !empty($_POST['module_assignment_id'])
                    ? (int) $_POST['module_assignment_id']
                    : null,
            'task_name' => trim(
                $_POST['task_name'] ?? ''
            ),
            'description' => trim(
                $_POST['description'] ?? ''
            ),
            'start_date' =>
                $_POST['start_date'] ?? null,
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
            'priority' =>
                $_POST['priority'] ?? null,
            'status' =>
                $_POST['status'] ?? 'TODO',
            'dependencies' => trim(
                $_POST['dependencies'] ?? ''
            ),
            'milestone' => trim(
                $_POST['milestone'] ?? ''
            ),
            'deliverable' => trim(
                $_POST['deliverable'] ?? ''
            )
        ];

        $errors = validateRequiredFields(
            $data,
            [
                'module_id',
                'task_name'
            ]
        );

        if (!empty($errors)) {
            Session::flash(
                'error',
                'Task name is required.'
            );

            redirectTo(
                'tasks/create?module_id='
                . $data['module_id']
            );
        }

        $this->taskModel->create($data);

        Session::flash(
            'success',
            'Task created successfully.'
        );

        redirectTo(
            'tasks?module_id='
            . $data['module_id']
        );
    }

    /**
     * Show a task.
     */
    public function view(): void
    {
        requireLogin();

        $id = (int) ($_GET['id'] ?? 0);

        $task = $this->taskModel->findById($id);

        if (!$task) {
            http_response_code(404);
            echo 'Task not found.';
            return;
        }

        $this->view('tasks/view', [
            'task' => $task
        ]);
    }

    /**
     * Show edit form.
     */
    public function edit(): void
    {
        requireLogin();

        $id = (int) ($_GET['id'] ?? 0);

        $task = $this->taskModel->findById($id);

        if (!$task) {
            http_response_code(404);
            echo 'Task not found.';
            return;
        }

        $assignments = $this->assignmentModel
            ->getByModule($task['module_id']);

        $this->view('tasks/edit', [
            'task' => $task,
            'assignments' => $assignments
        ]);
    }

    /**
     * Update a task.
     */
    public function update(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);

        $data = $_POST;

        $data['task_name'] = trim(
            $_POST['task_name'] ?? ''
        );

        $errors = validateRequiredFields(
            $data,
            ['task_name']
        );

        if (!empty($errors)) {
            Session::flash(
                'error',
                'Task name is required.'
            );

            redirectTo('tasks/edit?id=' . $id);
        }

        $this->taskModel->update($id, $data);

        Session::flash(
            'success',
            'Task updated successfully.'
        );

        redirectTo(
            'tasks?module_id='
            . (int) ($_POST['module_id'] ?? 0)
        );
    }

    /**
     * Delete a task.
     */
    public function delete(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);
        $moduleId = (int) (
            $_POST['module_id'] ?? 0
        );

        $this->taskModel->delete($id);

        Session::flash(
            'success',
            'Task deleted successfully.'
        );

        redirectTo(
            'tasks?module_id=' . $moduleId
        );
    }
}