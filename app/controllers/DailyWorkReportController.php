<?php

class DailyWorkReportController extends Controller
{
    private DailyWorkReport $reportModel;
    private Task $taskModel;

    public function __construct()
    {
        $this->reportModel = new DailyWorkReport();
        $this->taskModel = new Task();
    }

    /**
     * Show reports for a task.
     */
    public function index(): void
    {
        requireLogin();

        $taskId = (int) (
            $_GET['task_id'] ?? 0
        );

        $task = $this->taskModel->findById($taskId);

        if (!$task) {
            http_response_code(404);
            echo 'Task not found.';
            return;
        }

        $reports = $this->reportModel
            ->getByTask($taskId);

        $this->view('daily-work-reports/index', [
            'task' => $task,
            'reports' => $reports
        ]);
    }

    /**
     * Show create-report form.
     */
    public function create(): void
    {
        requireLogin();

        $taskId = (int) (
            $_GET['task_id'] ?? 0
        );

        $task = $this->taskModel->findById($taskId);

        if (!$task) {
            http_response_code(404);
            echo 'Task not found.';
            return;
        }

        $this->view('daily-work-reports/create', [
            'task' => $task
        ]);
    }

    /**
     * Store a daily work report.
     */
    public function store(): void
    {
        requireLogin();

        $data = [
            'task_id' => (int) (
                $_POST['task_id'] ?? 0
            ),
            'user_id' => Auth::id(),
            'report_date' =>
                $_POST['report_date']
                ?? date('Y-m-d'),
            'work_description' => trim(
                $_POST['work_description'] ?? ''
            ),
            'hours_worked' =>
                $_POST['hours_worked'] ?? null,
            'progress_percentage' =>
                $_POST['progress_percentage'] ?? null,
            'status' =>
                $_POST['status'] ?? 'WORKING',
            'remarks' => trim(
                $_POST['remarks'] ?? ''
            )
        ];

        $errors = validateRequiredFields(
            $data,
            [
                'task_id',
                'work_description'
            ]
        );

        if (!empty($errors)) {
            Session::flash(
                'error',
                'Please enter the work description.'
            );

            redirectTo(
                'daily-work-reports/create?task_id='
                . $data['task_id']
            );
        }

        $this->reportModel->create($data);

        Session::flash(
            'success',
            'Daily work report submitted.'
        );

        redirectTo(
            'daily-work-reports?task_id='
            . $data['task_id']
        );
    }

    /**
     * Show one report.
     */
    public function view(): void
    {
    requireLogin();

    $id = (int) ($_GET['id'] ?? 0);

    $report = $this->reportModel->findById($id);

    if (!$report) {
        http_response_code(404);
        echo 'Report not found.';
        return;
    }

    $this->view('daily-work-reports/view', [
        'report' => $report
    ]);
    }