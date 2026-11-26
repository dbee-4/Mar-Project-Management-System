<?php

class ProjectPeopleController extends Controller
{
    private ProjectPerson $projectPersonModel;
    private Project $projectModel;
    private User $userModel;

    public function __construct()
    {
        $this->projectPersonModel = new ProjectPerson();
        $this->projectModel = new Project();
        $this->userModel = new User();
    }

    /**
     * Show people assigned to projects.
     */
    public function index(): void
    {
        requireNonTrainee();

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $projects = $this->projectModel->getAll();

        if ($projectId > 0) {
            $project = $this->projectModel->findById($projectId);
            $people = $this->projectPersonModel->getByProject($projectId);
        } else {
            $project = null;
            $people = $this->projectPersonModel->getAll();
        }

        $this->view('project-people/index', [
            'project' => $project,
            'projects' => $projects,
            'people' => $people,
            'pageTitle' => $project ? 'Members: ' . $project['project_name'] : 'Project People'
        ]);
    }

    /**
     * Show assignment form.
     */
    public function assign(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can assign project members.');
            redirectTo('project-people');
        }

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $project = $projectId > 0 ? $this->projectModel->findById($projectId) : null;
        $projects = $this->projectModel->getAll();
        $users = $this->userModel->getActiveUsers();

        $this->view('project-people/assign', [
            'project' => $project,
            'projects' => $projects,
            'users' => $users,
            'pageTitle' => 'Assign Project Member'
        ]);
    }

    /**
     * Store project-person assignment.
     */
    public function store(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can assign project members.');
            redirectTo('project-people');
        }

        $projectId = (int) ($_POST['project_id'] ?? 0);
        $assignMode = trim($_POST['assign_mode'] ?? 'single');
        $role = trim($_POST['role'] ?? '');
        $responsibility = trim($_POST['responsibility'] ?? '');
        $assignedAt = !empty($_POST['assigned_at']) ? $_POST['assigned_at'] : date('Y-m-d');
        $removedAt = !empty($_POST['removed_at']) ? $_POST['removed_at'] : null;

        if ($projectId <= 0) {
            Session::flash('error', 'Please select a project.');
            redirectTo('project-people/assign');
        }

        if ($assignMode === 'bulk') {
            $userIds = array_values(array_unique(array_filter(array_map('intval', $_POST['user_ids'] ?? []))));
            if (empty($userIds)) {
                Session::flash('error', 'Please select at least one user for bulk assignment.');
                redirectTo('project-people/assign?project_id=' . $projectId);
            }

            $db = Database::getConnection();
            $checkStmt = $db->prepare("SELECT id FROM project_people WHERE project_id = :pid AND user_id = :uid AND removed_at IS NULL LIMIT 1");
            $added = 0;
            $skipped = 0;

            foreach ($userIds as $uid) {
                $checkStmt->execute(['pid' => $projectId, 'uid' => $uid]);
                if ($checkStmt->fetchColumn()) {
                    $skipped++;
                    continue;
                }
                $u = $this->userModel->findById($uid);
                if (!$u) {
                    continue;
                }
                $this->projectPersonModel->create([
                    'project_id' => $projectId,
                    'user_id' => $uid,
                    'person_name' => $u['name'],
                    'role' => $role,
                    'responsibility' => $responsibility,
                    'assigned_at' => $assignedAt,
                    'removed_at' => $removedAt
                ]);
                $added++;
            }

            $msg = $added . ' member(s) assigned to project.';
            if ($skipped > 0) {
                $msg .= ' (' . $skipped . ' already assigned, skipped.)';
            }
            Session::flash('success', $msg);
            redirectTo('project-people?project_id=' . $projectId);
        }

        $userId = !empty($_POST['user_id']) ? (int) $_POST['user_id'] : null;
        $personName = trim($_POST['person_name'] ?? '');

        // If user_id selected, fetch user's name if person_name is empty
        if ($userId && empty($personName)) {
            $user = $this->userModel->findById($userId);
            if ($user) {
                $personName = $user['name'];
            }
        }

        $data = [
            'project_id' => $projectId,
            'user_id' => $userId,
            'person_name' => $personName,
            'role' => $role,
            'responsibility' => $responsibility,
            'assigned_at' => $assignedAt,
            'removed_at' => $removedAt
        ];

        if (empty($data['user_id']) && empty($data['person_name'])) {
            Session::flash(
                'error',
                'Please select a team member or enter a name.'
            );

            redirectTo('project-people/assign?project_id=' . $projectId);
        }

        $this->projectPersonModel->create($data);

        Session::flash(
            'success',
            'Member successfully assigned to project.'
        );

        redirectTo('project-people?project_id=' . $data['project_id']);
    }

    /**
     * Remove a person from a project.
     */
    public function delete(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can remove project members.');
            redirectTo('project-people');
        }

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $person = $this->projectPersonModel->findById($id);
        $projectId = $person['project_id'] ?? 0;

        if ($id > 0) {
            $this->projectPersonModel->delete($id);
            Session::flash(
                'success',
                'Member removed from project.'
            );
        }

        redirectTo($projectId > 0 ? 'project-people?project_id=' . $projectId : 'project-people');
    }
}