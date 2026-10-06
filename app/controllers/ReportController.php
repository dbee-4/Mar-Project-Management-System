<?php

class ReportController extends Controller
{
    private Report $reportModel;

    public function __construct()
    {
        $this->reportModel = new Report();
    }

    /**
     * Show report options.
     */
    public function index(): void
    {
        requireLogin();

        $this->view('reports/index');
    }

    /**
     * Show a complete project report.
     */
    public function project(): void
    {
        requireLogin();

        $projectId = (int) (
            $_GET['project_id'] ?? 0
        );

        $report = $this->reportModel
            ->getProjectReport($projectId);

        if (!$report) {
            http_response_code(404);
            echo 'Project report not found.';
            return;
        }

        $this->view('reports/project-report', [
            'report' => $report
        ]);
    }

    /**
     * Show projects belonging to a member.
     */
    public function member(): void
    {
        requireLogin();

        $userId = (int) (
            $_GET['user_id'] ?? 0
        );

        $projects = $this->reportModel
            ->getMemberProjects($userId);

        $this->view('reports/member-report', [
            'projects' => $projects,
            'userId' => $userId
        ]);
    }
}