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
     * Show people assigned to a project.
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

        $people = $this->projectPersonModel
            ->getByProject($projectId);

        $this->view('project-people/index', [
            'project' => $project,
            'people' => $people
        ]);
    }

    /**
     * Show assignment form.
     */
    public function assign(): void
    {
        requireLogin();

        $projectId = (int) (
            $_GET['project_id'] ?? 0
        );

        $project = $this->projectModel->findById($projectId);
        $users = $this->userModel->getActiveUsers();

        if (!$project) {
            http_response_code(404);
            echo 'Project not found.';
            return;
        }

        $this->view('project-people/assign', [
            'project' => $project,
            'users' => $users
        ]);
    }

    /**
     * Store project-person assignment.
     */
    public function store(): void
    {
        requireLogin();

        $data = [
            'project_id' => (int) (
                $_POST['project_id'] ?? 0
            ),
            'user_id' => !empty($_POST['user_id'])
                ? (int) $_POST['user_id']
                : null,
            'person_name' => trim(
                $_POST['person_name'] ?? ''
            ),
            'role' => trim(
                $_POST['role'] ?? ''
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
            $data['project_id'] <= 0
            || (
                !$data['user_id']
                && $data['person_name'] === ''
            )
        ) {
            Session::flash(
                'error',
                'Please select a user or enter a person name.'
            );

            redirectTo(
                'project-people/assign?project_id='
                . $data['project_id']
            );
        }

        $this->projectPersonModel->create($data);

        Session::flash(
            'success',
            'Person assigned to project successfully.'
        );

        redirectTo(
            'project-people?project_id='
            . $data['project_id']
        );
    }

    /**
     * Remove a person from a project.
     */
    public function delete(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);

        $this->projectPersonModel->delete($id);

        Session::flash(
            'success',
            'Project member removed.'
        );

        $projectId = (int) (
            $_POST['project_id'] ?? 0
        );

        redirectTo(
            'project-people?project_id='
            . $projectId
        );
    }
}