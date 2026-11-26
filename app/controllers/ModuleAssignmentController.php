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
     * Show people assigned to modules.
     */
    public function index(): void
    {
        requireNonTrainee();

        $moduleId = (int) ($_GET['module_id'] ?? 0);
        $allModules = $this->moduleModel->getAll();
        $allPeople = $this->projectPersonModel->getAll();

        if ($moduleId > 0) {
            $module = $this->moduleModel->findById($moduleId);
            $assignments = $this->assignmentModel->getByModule($moduleId);
            $people = $module ? $this->projectPersonModel->getByProject($module['project_id']) : $allPeople;
        } else {
            $module = null;
            $assignments = $this->assignmentModel->getAll();
            $people = $allPeople;
        }

        $this->view('module-assignments/index', [
            'module' => $module,
            'modules' => $allModules,
            'assignments' => $assignments,
            'people' => $people,
            'pageTitle' => $module ? 'Assignments: ' . $module['module_name'] : 'Module Assignments'
        ]);
    }

    /**
     * Assign a project person to a module.
     */
    public function store(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can assign members to modules.');
            redirectTo('module-assignments');
        }

        $assignMode = trim($_POST['assign_mode'] ?? 'single');
        $responsibility = trim($_POST['responsibility'] ?? '');
        $assignedAt = !empty($_POST['assigned_at']) ? $_POST['assigned_at'] : date('Y-m-d');
        $removedAt = !empty($_POST['removed_at']) ? $_POST['removed_at'] : null;

        if ($assignMode === 'bulk') {
            $moduleIds = array_values(array_unique(array_filter(array_map('intval', $_POST['module_ids'] ?? []))));
            $personIds = array_values(array_unique(array_filter(array_map('intval', $_POST['project_person_ids'] ?? []))));

            if (empty($moduleIds) || empty($personIds)) {
                Session::flash('error', 'Please select at least one module and one project member for bulk assignment.');
                redirectTo('module-assignments');
            }

            $db = Database::getConnection();
            $checkStmt = $db->prepare("SELECT id FROM module_assignments WHERE module_id = :mid AND project_person_id = :pid AND removed_at IS NULL LIMIT 1");
            $added = 0;
            $skipped = 0;

            foreach ($moduleIds as $mid) {
                foreach ($personIds as $pid) {
                    $checkStmt->execute(['mid' => $mid, 'pid' => $pid]);
                    if ($checkStmt->fetchColumn()) {
                        $skipped++;
                        continue;
                    }
                    $this->assignmentModel->create([
                        'module_id' => $mid,
                        'project_person_id' => $pid,
                        'responsibility' => $responsibility,
                        'assigned_at' => $assignedAt,
                        'removed_at' => $removedAt
                    ]);
                    $added++;
                }
            }

            $msg = $added . ' module assignment(s) created.';
            if ($skipped > 0) {
                $msg .= ' (' . $skipped . ' already assigned, skipped.)';
            }
            Session::flash('success', $msg);
            redirectTo('module-assignments?module_id=' . $moduleIds[0]);
        }

        $data = [
            'module_id' => (int) ($_POST['module_id'] ?? 0),
            'project_person_id' => (int) ($_POST['project_person_id'] ?? 0),
            'responsibility' => $responsibility,
            'assigned_at' => $assignedAt,
            'removed_at' => $removedAt
        ];

        if ($data['module_id'] <= 0 || $data['project_person_id'] <= 0) {
            Session::flash(
                'error',
                'Please select both a module and a project member.'
            );

            redirectTo('module-assignments' . ($data['module_id'] > 0 ? '?module_id=' . $data['module_id'] : ''));
        }

        $this->assignmentModel->create($data);

        Session::flash(
            'success',
            'Member assigned to module successfully.'
        );

        redirectTo('module-assignments?module_id=' . $data['module_id']);
    }

    /**
     * Remove a module assignment.
     */
    public function delete(): void
    {
        requireNonTrainee();

        if (!isManager()) {
            Session::flash('error', 'Access Denied: Only project managers and administrators can remove module assignments.');
            redirectTo('module-assignments');
        }

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $assignment = $this->assignmentModel->findById($id);
        $moduleId = $assignment['module_id'] ?? 0;

        if ($id > 0) {
            $this->assignmentModel->delete($id);
            Session::flash(
                'success',
                'Module assignment removed successfully.'
            );
        }

        redirectTo($moduleId > 0 ? 'module-assignments?module_id=' . $moduleId : 'module-assignments');
    }
}