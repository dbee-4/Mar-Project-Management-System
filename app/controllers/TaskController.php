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
     * Show tasks.
     */
    public function index(): void
    {
        requireNonTrainee();

        $userId = Auth::id();
        $moduleId = (int) ($_GET['module_id'] ?? 0);
        $filter = $_GET['filter'] ?? (isTeamMember() ? 'my' : 'all');
        $allModules = $this->moduleModel->getAll();

        if (isTeamMember() && $filter === 'my' && $moduleId <= 0) {
            $module = null;
            $tasks = $this->taskModel->getByUser($userId);
            $assignments = $this->assignmentModel->getAll();
        } elseif ($moduleId > 0) {
            $module = $this->moduleModel->findById($moduleId);
            $tasks = $this->taskModel->getByModule($moduleId);
            $assignments = $this->assignmentModel->getByModule($moduleId);
        } else {
            $module = null;
            $tasks = $this->taskModel->getAll();
            $assignments = $this->assignmentModel->getAll();
        }

        $myTasksCount = isTeamMember() ? count($this->taskModel->getByUser($userId)) : 0;
        $allTasksCount = count($this->taskModel->getAll());
        $userTaskIds = isTeamMember() ? $this->taskModel->getUserTaskIds($userId) : [];

        $this->view('tasks/index', [
            'module' => $module,
            'modules' => $allModules,
            'tasks' => $tasks,
            'assignments' => $assignments,
            'filter' => $filter,
            'myTasksCount' => $myTasksCount,
            'allTasksCount' => $allTasksCount,
            'userTaskIds' => $userTaskIds,
            'pageTitle' => isTeamMember() && $filter === 'my' ? 'My Assigned Tasks' : ($module ? 'Tasks: ' . $module['module_name'] : 'Tasks Pipeline')
        ]);
    }

    /**
     * Show create-task form.
     */
    public function create(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can create tasks.');
            redirectTo('tasks');
        }

        $moduleId = (int) ($_GET['module_id'] ?? 0);
        $module = $moduleId > 0 ? $this->moduleModel->findById($moduleId) : null;
        $modules = $this->moduleModel->getAll();
        $assignments = $moduleId > 0
            ? $this->assignmentModel->getByModule($moduleId)
            : $this->assignmentModel->getAll();

        $this->view('tasks/create', [
            'module' => $module,
            'modules' => $modules,
            'assignments' => $assignments,
            'pageTitle' => 'Add Task'
        ]);
    }

    /**
     * Store a task.
     */
    public function store(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can create tasks.');
            redirectTo('tasks');
        }

        $data = [
            'module_id' => (int) ($_POST['module_id'] ?? 0),
            'module_assignment_id' => !empty($_POST['module_assignment_id'])
                ? (int) $_POST['module_assignment_id']
                : null,
            'task_name' => trim($_POST['task_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
            'expected_end_date' => !empty($_POST['expected_end_date']) ? $_POST['expected_end_date'] : null,
            'actual_end_date' => !empty($_POST['actual_end_date']) ? $_POST['actual_end_date'] : null,
            'expected_duration' => !empty($_POST['expected_duration']) ? (float) $_POST['expected_duration'] : null,
            'actual_duration' => !empty($_POST['actual_duration']) ? (float) $_POST['actual_duration'] : null,
            'progress_percentage' => (float) ($_POST['progress_percentage'] ?? 0),
            'priority' => !empty($_POST['priority']) ? $_POST['priority'] : 'MEDIUM',
            'status' => $_POST['status'] ?? 'PENDING',
            'dependencies' => trim($_POST['dependencies'] ?? ''),
            'milestone' => trim($_POST['milestone'] ?? ''),
            'deliverable' => trim($_POST['deliverable'] ?? ''),
            'remarks' => trim($_POST['remarks'] ?? '')
        ];

        $errors = validateRequiredFields(
            $data,
            [
                'module_id',
                'task_name'
            ]
        );

        if (!empty($errors) || $data['module_id'] <= 0) {
            $_SESSION['old'] = $_POST;
            Session::flash(
                'error',
                'Please select a module and enter the task name.'
            );

            redirectTo('tasks/create' . ($data['module_id'] > 0 ? '?module_id=' . $data['module_id'] : ''));
        }

        $assignMode = trim($_POST['assign_mode'] ?? 'single');
        $bulkAssignmentIds = array_values(array_unique(array_filter(array_map('intval', $_POST['module_assignment_ids'] ?? []))));

        if ($assignMode === 'bulk' && !empty($bulkAssignmentIds)) {
            $createdCount = 0;
            foreach ($bulkAssignmentIds as $maId) {
                $row = $data;
                $row['module_assignment_id'] = $maId;
                $this->taskModel->create($row);
                $createdCount++;
            }
            unset($_SESSION['old']);
            Session::flash('success', $createdCount . ' task(s) created and assigned.');
            redirectTo('tasks?module_id=' . $data['module_id']);
        }

        $this->taskModel->create($data);

        unset($_SESSION['old']);
        Session::flash(
            'success',
            'Task created successfully.'
        );

        redirectTo('tasks?module_id=' . $data['module_id']);
    }

    /**
     * Show one task.
     */
    public function show(): void
    {
        requireNonTrainee();

        $id = (int) ($_GET['id'] ?? 0);

        $task = $this->taskModel->findById($id);

        if (!$task) {
            Session::flash('error', 'Task not found.');
            redirectTo('tasks');
        }

        $reports = (new DailyWorkReport())->getByTask($id);

        $this->view('tasks/view', [
            'task' => $task,
            'reports' => $reports,
            'pageTitle' => 'Task: ' . $task['task_name']
        ]);
    }

    /**
     * Show edit form.
     */
    public function edit(): void
    {
        requireNonTrainee();

        $id = (int) ($_GET['id'] ?? 0);

        if (isTeamMember()) {
            $userTaskIds = $this->taskModel->getUserTaskIds(Auth::id());
            if (!in_array($id, $userTaskIds)) {
                Session::flash('error', 'Access Denied: You can only edit tasks assigned to you.');
                redirectTo('tasks');
            }
        }

        $task = $this->taskModel->findById($id);

        if (!$task) {
            Session::flash('error', 'Task not found.');
            redirectTo('tasks');
        }

        $modules = $this->moduleModel->getAll();
        $assignments = $this->assignmentModel->getByModule($task['module_id']);

        $this->view('tasks/edit', [
            'task' => $task,
            'modules' => $modules,
            'assignments' => $assignments,
            'pageTitle' => 'Edit Task'
        ]);
    }

    /**
     * Update a task.
     */
    public function update(): void
    {
        requireNonTrainee();

        $id = (int) ($_POST['id'] ?? 0);

        $data = [
            'module_id' => (int) ($_POST['module_id'] ?? 0),
            'module_assignment_id' => !empty($_POST['module_assignment_id'])
                ? (int) $_POST['module_assignment_id']
                : null,
            'task_name' => trim($_POST['task_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
            'expected_end_date' => !empty($_POST['expected_end_date']) ? $_POST['expected_end_date'] : null,
            'actual_end_date' => !empty($_POST['actual_end_date']) ? $_POST['actual_end_date'] : null,
            'expected_duration' => !empty($_POST['expected_duration']) ? (float) $_POST['expected_duration'] : null,
            'actual_duration' => !empty($_POST['actual_duration']) ? (float) $_POST['actual_duration'] : null,
            'progress_percentage' => (float) ($_POST['progress_percentage'] ?? 0),
            'priority' => !empty($_POST['priority']) ? $_POST['priority'] : 'MEDIUM',
            'status' => $_POST['status'] ?? 'PENDING',
            'dependencies' => trim($_POST['dependencies'] ?? ''),
            'milestone' => trim($_POST['milestone'] ?? ''),
            'deliverable' => trim($_POST['deliverable'] ?? ''),
            'remarks' => trim($_POST['remarks'] ?? '')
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
                'Please enter the task name.'
            );

            redirectTo('tasks/edit?id=' . $id);
        }

        $this->taskModel->update($id, $data);

        Session::flash(
            'success',
            'Task updated successfully.'
        );

        redirectTo('tasks?module_id=' . $data['module_id']);
    }

    /**
     * Delete a task.
     */
    public function delete(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can delete tasks.');
            redirectTo('tasks');
        }

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $task = $this->taskModel->findById($id);
        $moduleId = $task['module_id'] ?? 0;

        if ($id > 0) {
            try {
                $this->taskModel->delete($id);
                Session::flash(
                    'success',
                    'Task deleted successfully.'
                );
            } catch (Exception $e) {
                Session::flash(
                    'error',
                    'Cannot delete task with linked daily work reports.'
                );
            }
        }

        redirectTo($moduleId > 0 ? 'tasks?module_id=' . $moduleId : 'tasks');
    }
}