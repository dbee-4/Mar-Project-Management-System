<?php

class ReportController extends Controller
{
    private Report $reportModel;
    private Project $projectModel;
    private User $userModel;

    public function __construct()
    {
        $this->reportModel = new Report();
        $this->projectModel = new Project();
        $this->userModel = new User();
    }

    /**
     * Show report options and index.
     */
    public function index(): void
    {
        requireNonTrainee();

        $userId = Auth::id();
        $filter = $_GET['filter'] ?? (isTeamMember() ? 'my' : 'all');

        $allProjects = $this->projectModel->getAll();
        $myProjects = $this->projectModel->getByUser($userId);

        if (isTeamMember() && $filter === 'my') {
            $projects = $myProjects;
        } else {
            $projects = $allProjects;
        }

        if (isTeamMember()) {
            $currentUser = $this->userModel->findById($userId);
            $members = $currentUser ? [$currentUser] : [];
        } else {
            $members = $this->userModel->getActiveUsers();
        }

        $this->view('reports/index', [
            'projects' => $projects,
            'members' => $members,
            'filter' => $filter,
            'myProjectsCount' => count($myProjects),
            'allProjectsCount' => count($allProjects),
            'pageTitle' => 'Reports & Analytics'
        ]);
    }

    /**
     * Web route alias for project report.
     */
    public function projectReport(): void
    {
        $this->project();
    }

    /**
     * Show a complete project report.
     */
    public function project(): void
    {
        requireNonTrainee();

        $projectId = (int) ($_GET['id'] ?? $_GET['project_id'] ?? 0);

        $report = $this->reportModel->getProjectReport($projectId);

        if (!$report) {
            Session::flash('error', 'Project report not found.');
            redirectTo('reports');
        }

        $dailyReportModel = new DailyWorkReport();
        $dailyReports = $dailyReportModel->getByProject($projectId);

        $this->view('reports/project-report', [
            'report' => $report,
            'project' => $report,
            'people' => $report['people'] ?? [],
            'modules' => $report['modules'] ?? [],
            'tasks' => $report['tasks'] ?? [],
            'documents' => $report['documents'] ?? [],
            'dailyReports' => $dailyReports,
            'pageTitle' => 'Project Report: ' . $report['project_name']
        ]);
    }

    /**
     * Web route alias for member report.
     */
    public function memberReport(): void
    {
        $this->member();
    }

    /**
     * Show projects belonging to a member.
     */
    public function member(): void
    {
        requireNonTrainee();

        $userId = (int) ($_GET['id'] ?? $_GET['user_id'] ?? 0);
        if ($userId <= 0 && Auth::check()) {
            $userId = Auth::id();
        }

        if (isTeamMember() && $userId !== Auth::id()) {
            Session::flash('error', 'You can only view your own performance audit report.');
            redirectTo('reports/member?id=' . Auth::id());
        }

        $member = $this->userModel->findById($userId);

        if (!$member) {
            Session::flash('error', 'Team member not found.');
            redirectTo('reports');
        }

        $projects = $this->reportModel->getMemberProjects($userId);
        $dailyReportModel = new DailyWorkReport();
        $dailyReports = $dailyReportModel->getByUser($userId);

        $this->view('reports/member-report', [
            'member' => $member,
            'projects' => $projects,
            'dailyReports' => $dailyReports,
            'userId' => $userId,
            'pageTitle' => 'Member Report: ' . $member['name']
        ]);
    }
}