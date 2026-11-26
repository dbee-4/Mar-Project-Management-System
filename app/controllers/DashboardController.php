<?php

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index(): void
    {
        requireLogin();

        $attendanceModel = new Attendance();
        $todayAttendance = $attendanceModel->getTodayForUser((int) currentUserId());

        if (isTrainee()) {
            $recentAttendances = $attendanceModel->getByUser((int) currentUserId(), 10);
            $this->view('dashboard/trainee', [
                'pageTitle' => 'Trainee Workspace',
                'user' => Auth::user(),
                'todayAttendance' => $todayAttendance,
                'recentAttendances' => $recentAttendances
            ]);
            return;
        }

        $db = Database::getConnection();
        $userId = currentUserId();
        $role = currentUserRole() ?? 'TEAM_MEMBER';

        // Base Company-Wide Stats (for Admin & General Context)
        $totalProjects = (int) $db->query("SELECT COUNT(*) FROM projects")->fetchColumn();
        $activeProjects = (int) $db->query("SELECT COUNT(*) FROM projects WHERE status = 'IN_PROGRESS' OR status = 'PLANNED'")->fetchColumn();
        $completedProjects = (int) $db->query("SELECT COUNT(*) FROM projects WHERE status = 'COMPLETED'")->fetchColumn();
        $totalClients = (int) $db->query("SELECT COUNT(*) FROM clients")->fetchColumn();
        $totalTasks = (int) $db->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
        $pendingTasks = (int) $db->query("SELECT COUNT(*) FROM tasks WHERE status != 'COMPLETED' AND status != 'CANCELLED'")->fetchColumn();
        $completedTasks = (int) $db->query("SELECT COUNT(*) FROM tasks WHERE status = 'COMPLETED'")->fetchColumn();
        $dailyReports = (int) $db->query("SELECT COUNT(*) FROM daily_work_reports")->fetchColumn();
        $totalTeamMembers = (int) $db->query("SELECT COUNT(*) FROM users WHERE status = 'ACTIVE'")->fetchColumn();

        $stats = [
            'total_projects' => $totalProjects,
            'active_projects' => $activeProjects,
            'completed_projects' => $completedProjects,
            'total_clients' => $totalClients,
            'total_tasks' => $totalTasks,
            'pending_tasks' => $pendingTasks,
            'completed_tasks' => $completedTasks,
            'daily_reports' => $dailyReports,
            'total_team_members' => $totalTeamMembers
        ];

        // Role-Specific Datasets
        $myStats = [];
        $myTasks = [];
        $myProjects = [];
        $recentReports = [];
        $recentProjects = [];

        if (isTeamMember()) {
            // Team Member specific metrics
            $stmt = $db->prepare(
                "SELECT COUNT(DISTINCT tasks.id)
                 FROM tasks
                 INNER JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
                 INNER JOIN project_people ON project_people.id = module_assignments.project_person_id
                 WHERE project_people.user_id = :uid"
            );
            $stmt->execute(['uid' => $userId]);
            $myTotalTasks = (int) $stmt->fetchColumn();

            $stmt = $db->prepare(
                "SELECT COUNT(DISTINCT tasks.id)
                 FROM tasks
                 INNER JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
                 INNER JOIN project_people ON project_people.id = module_assignments.project_person_id
                 WHERE project_people.user_id = :uid AND tasks.status != 'COMPLETED' AND tasks.status != 'CANCELLED'"
            );
            $stmt->execute(['uid' => $userId]);
            $myPendingTasks = (int) $stmt->fetchColumn();

            $stmt = $db->prepare(
                "SELECT COUNT(DISTINCT tasks.id)
                 FROM tasks
                 INNER JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
                 INNER JOIN project_people ON project_people.id = module_assignments.project_person_id
                 WHERE project_people.user_id = :uid AND tasks.status = 'COMPLETED'"
            );
            $stmt->execute(['uid' => $userId]);
            $myCompletedTasks = (int) $stmt->fetchColumn();

            $stmt = $db->prepare("SELECT COALESCE(SUM(hours_spent), 0) FROM daily_work_reports WHERE user_id = :uid");
            $stmt->execute(['uid' => $userId]);
            $myHoursLogged = (float) $stmt->fetchColumn();

            $stmt = $db->prepare("SELECT COUNT(DISTINCT project_id) FROM project_people WHERE user_id = :uid");
            $stmt->execute(['uid' => $userId]);
            $myProjectsCount = (int) $stmt->fetchColumn();

            $myStats = [
                'my_tasks' => $myTotalTasks,
                'my_pending_tasks' => $myPendingTasks,
                'my_completed_tasks' => $myCompletedTasks,
                'my_hours_logged' => $myHoursLogged,
                'my_projects_count' => $myProjectsCount
            ];

            // Member's Assigned Tasks
            $stmt = $db->prepare(
                "SELECT DISTINCT tasks.*, projects.project_name, modules.module_name
                 FROM tasks
                 INNER JOIN modules ON modules.id = tasks.module_id
                 INNER JOIN projects ON projects.id = modules.project_id
                 INNER JOIN module_assignments ON module_assignments.id = tasks.module_assignment_id
                 INNER JOIN project_people ON project_people.id = module_assignments.project_person_id
                 WHERE project_people.user_id = :uid
                 ORDER BY tasks.id DESC
                 LIMIT 6"
            );
            $stmt->execute(['uid' => $userId]);
            $myTasks = $stmt->fetchAll();

            // Member's Associated Projects
            $stmt = $db->prepare(
                "SELECT projects.*, clients.client_name, project_people.role AS my_role
                 FROM projects
                 INNER JOIN project_people ON project_people.project_id = projects.id
                 LEFT JOIN clients ON clients.id = projects.client_id
                 WHERE project_people.user_id = :uid
                 GROUP BY projects.id
                 ORDER BY projects.id DESC
                 LIMIT 5"
            );
            $stmt->execute(['uid' => $userId]);
            $myProjects = $stmt->fetchAll();

            // Member's Work Logs
            $stmt = $db->prepare(
                "SELECT daily_work_reports.*, tasks.task_name, users.name AS user_name
                 FROM daily_work_reports
                 INNER JOIN tasks ON tasks.id = daily_work_reports.task_id
                 INNER JOIN users ON users.id = daily_work_reports.user_id
                 WHERE daily_work_reports.user_id = :uid
                 ORDER BY daily_work_reports.report_date DESC, daily_work_reports.id DESC
                 LIMIT 5"
            );
            $stmt->execute(['uid' => $userId]);
            $recentReports = $stmt->fetchAll();
        } else {
            // Admin and Project Manager global views
            $projectModel = new Project();
            $allProjects = $projectModel->getAll();
            $recentProjects = array_slice($allProjects, 0, 5);

            $recentReports = $db->query(
                "SELECT
                    daily_work_reports.*,
                    users.name AS user_name,
                    tasks.task_name,
                    daily_work_reports.hours_spent
                 FROM daily_work_reports
                 INNER JOIN tasks ON tasks.id = daily_work_reports.task_id
                 LEFT JOIN users ON users.id = daily_work_reports.user_id
                 ORDER BY daily_work_reports.report_date DESC, daily_work_reports.id DESC
                 LIMIT 5"
            )->fetchAll();
        }

        $data = [
            'role' => $role,
            'stats' => $stats,
            'myStats' => $myStats,
            'myTasks' => $myTasks,
            'myProjects' => $myProjects,
            'recentProjects' => $recentProjects,
            'recentReports' => $recentReports,
            'todayAttendance' => $todayAttendance,
            'pageTitle' => isTeamMember() ? 'My Workspace' : (isAdmin() ? 'Executive Dashboard' : 'Project Management Hub')
        ];

        $this->view('dashboard/index', $data);
    }
}