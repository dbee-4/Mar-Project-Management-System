<?php

class DailyWorkReportController extends Controller
{
    private DailyWorkReport $reportModel;
    private Task $taskModel;
    private User $userModel;

    public function __construct()
    {
        $this->reportModel = new DailyWorkReport();
        $this->taskModel = new Task();
        $this->userModel = new User();
    }

    /**
     * Show daily work reports.
     */
    public function index(): void
    {
        requireNonTrainee();

        $userId = Auth::id();
        $taskId = (int) ($_GET['task_id'] ?? 0);
        $filter = $_GET['filter'] ?? (isTeamMember() ? 'my' : 'all');
        $allTasks = $this->taskModel->getAll();

        if ($taskId > 0) {
            $task = $this->taskModel->findById($taskId);
            $reports = $this->reportModel->getByTask($taskId);
        } elseif (isTeamMember() && $filter === 'my') {
            $task = null;
            $reports = $this->reportModel->getByUser($userId);
        } else {
            $task = null;
            $reports = $this->reportModel->getAll();
        }

        $myReportsCount = count($this->reportModel->getByUser($userId));
        $allReportsCount = count($this->reportModel->getAll());

        $this->view('daily-work-reports/index', [
            'task' => $task,
            'tasks' => $allTasks,
            'reports' => $reports,
            'filter' => $filter,
            'myReportsCount' => $myReportsCount,
            'allReportsCount' => $allReportsCount,
            'pageTitle' => isTeamMember() && $filter === 'my' ? 'My Work Reports' : ($task ? 'Reports: ' . $task['task_name'] : 'Daily Work Reports')
        ]);
    }

    /**
     * Show create-report form.
     */
    public function create(): void
    {
        requireNonTrainee();

        $taskId = (int) ($_GET['task_id'] ?? 0);
        $task = $taskId > 0 ? $this->taskModel->findById($taskId) : null;
        $tasks = $this->taskModel->getAll();
        $users = $this->userModel->getActiveUsers();

        $this->view('daily-work-reports/create', [
            'task' => $task,
            'tasks' => $tasks,
            'users' => $users,
            'currentUser' => Auth::user(),
            'pageTitle' => 'Add Daily Work Report'
        ]);
    }

    /**
     * Show Google Sheets style multi-tab Daily Work Sheet.
     */
    public function sheet(): void
    {
        requireNonTrainee();

        $currentUserId = Auth::id();
        $members = $this->userModel->getActiveUsers();

        // Determine active tab
        $activeTab = $_GET['tab'] ?? null;
        if (!$activeTab) {
            $activeTab = isTeamMember() ? (string) $currentUserId : 'all';
        }

        $allReports = $this->reportModel->getAll();

        // Group reports by user_id
        $reportsByUser = [];
        foreach ($members as $m) {
            $reportsByUser[$m['id']] = [];
        }
        foreach ($allReports as $rep) {
            $uid = (int) ($rep['user_id'] ?? 0);
            if (isset($reportsByUser[$uid])) {
                $reportsByUser[$uid][] = $rep;
            } else {
                $reportsByUser[$uid] = [$rep];
            }
        }

        // Available tasks for logging
        if (isTeamMember()) {
            $tasks = $this->taskModel->getByUser($currentUserId);
            if (empty($tasks)) {
                $tasks = $this->taskModel->getAll();
            }
        } else {
            $tasks = $this->taskModel->getAll();
        }

        $this->view('daily-work-reports/sheet', [
            'members' => $members,
            'reportsByUser' => $reportsByUser,
            'allReports' => $allReports,
            'activeTab' => $activeTab,
            'tasks' => $tasks,
            'currentUserId' => $currentUserId,
            'pageTitle' => 'Daily Work Sheet'
        ]);
    }

    /**
     * Store a daily work report.
     */
    public function store(): void
    {
        requireNonTrainee();

        $redirectTo = $_POST['redirect_to'] ?? 'daily-work-reports';

        // Enforce user ID: team members can only log reports for themselves
        if (isTeamMember()) {
            $userId = Auth::id();
        } else {
            $userId = !empty($_POST['user_id']) ? (int) $_POST['user_id'] : Auth::id();
        }

        $taskId = (int) ($_POST['task_id'] ?? 0);
        $hours = !empty($_POST['hours_spent'])
            ? (float) $_POST['hours_spent']
            : (!empty($_POST['hours_worked']) ? (float) $_POST['hours_worked'] : null);

        $status = $_POST['status'] ?? 'IN_PROGRESS';
        if ($status === 'WORKING') {
            $status = 'IN_PROGRESS';
        }

        $data = [
            'task_id' => $taskId,
            'user_id' => $userId,
            'report_date' => !empty($_POST['report_date']) ? $_POST['report_date'] : date('Y-m-d'),
            'work_description' => trim($_POST['work_description'] ?? ''),
            'page_link' => trim($_POST['page_link'] ?? ''),
            'tables_used' => trim($_POST['tables_used'] ?? ''),
            'new_tables_fields' => trim($_POST['new_tables_fields'] ?? ''),
            'hours_spent' => $hours,
            'hours_worked' => $hours,
            'progress_percentage' => !empty($_POST['progress_percentage']) ? (float) $_POST['progress_percentage'] : null,
            'status' => $status,
            'remarks' => trim($_POST['remarks'] ?? '')
        ];

        $errors = validateRequiredFields(
            $data,
            [
                'task_id',
                'work_description'
            ]
        );

        if (!empty($errors) || $data['task_id'] <= 0) {
            $_SESSION['old'] = $_POST;
            Session::flash(
                'error',
                'Please select a task and enter the work description.'
            );

            redirectTo($redirectTo);
        }

        $this->reportModel->create($data);

        unset($_SESSION['old']);
        Session::flash(
            'success',
            'Work report row recorded successfully.'
        );

        redirectTo($redirectTo);
    }

    /**
     * Show one report.
     */
    public function show(): void
    {
        requireNonTrainee();

        $id = (int) ($_GET['id'] ?? 0);

        $report = $this->reportModel->findById($id);

        if (!$report) {
            Session::flash('error', 'Report not found.');
            redirectTo('daily-work-reports');
        }

        $this->view('daily-work-reports/view', [
            'report' => $report,
            'pageTitle' => 'Daily Report #' . $report['id']
        ]);
    }

    /**
     * Delete a work report row.
     */
    public function delete(): void
    {
        requireNonTrainee();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $redirectTo = $_POST['redirect_to'] ?? $_GET['redirect_to'] ?? 'daily-work-reports';

        $report = $this->reportModel->findById($id);

        if (!$report) {
            Session::flash('error', 'Report not found.');
            redirectTo($redirectTo);
        }

        // Permission: only author or managers/admin can delete
        if (isTeamMember() && (int) ($report['user_id'] ?? 0) !== Auth::id()) {
            Session::flash('error', 'You can only delete your own work report entries.');
            redirectTo($redirectTo);
        }

        $this->reportModel->delete($id);

        Session::flash('success', 'Work report row deleted successfully.');
        redirectTo($redirectTo);
    }
}