<?php

class BugSheetController extends Controller
{
    /**
     * All-role Sheet View for QA / Bug Tracking.
     */
    public function index(): void
    {
        requireLogin();

        $filters = [
            'project_id' => trim($_GET['project_id'] ?? ''),
            'execution_status' => trim($_GET['execution_status'] ?? ''),
            'bug_severity' => trim($_GET['bug_severity'] ?? ''),
            'bug_priority' => trim($_GET['bug_priority'] ?? ''),
            'reported_to_id' => trim($_GET['reported_to_id'] ?? ''),
            'search' => trim($_GET['search'] ?? ''),
        ];

        $bugs = (new BugReport())->getFiltered($filters);
        $users = (new User())->getActiveUsers();

        $db = Database::getConnection();
        $projects = $db->query("SELECT id, project_code, project_name FROM projects ORDER BY project_name ASC")->fetchAll();

        $this->view('bug-sheet/index', [
            'pageTitle' => 'QA & Bug Sheet',
            'bugs' => $bugs,
            'projects' => $projects,
            'users' => $users,
            'filters' => $filters
        ]);
    }

    /**
     * Store a new QA / Bug entry and send notifications for Reported To / Fixed By.
     */
    public function store(): void
    {
        requireLogin();

        $data = $this->extractAndValidatePayload();
        if ($data === null) {
            redirectTo('bug-sheet');
        }

        $data['created_by'] = currentUserId();
        $newId = (int) (new BugReport())->create($data);

        $this->dispatchAssignmentsNotifications($newId, $data, null, null);

        Session::flash('success', 'Bug / QA entry #' . $newId . ' added to the sheet.');
        redirectTo('bug-sheet');
    }

    /**
     * Update an existing QA / Bug entry and notify newly assigned Reported To / Fixed By users.
     */
    public function update(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);
        $model = new BugReport();
        $existing = $model->findById($id);

        if (!$existing) {
            Session::flash('error', 'Bug entry not found.');
            redirectTo('bug-sheet');
        }

        $data = $this->extractAndValidatePayload();
        if ($data === null) {
            redirectTo('bug-sheet');
        }

        $model->update($id, $data);

        $prevReportedTo = isset($existing['reported_to_id']) ? (int) $existing['reported_to_id'] : null;
        $prevFixedBy = isset($existing['fixed_by_id']) ? (int) $existing['fixed_by_id'] : null;
        $this->dispatchAssignmentsNotifications($id, $data, $prevReportedTo, $prevFixedBy);

        Session::flash('success', 'Bug / QA entry #' . $id . ' updated.');
        redirectTo('bug-sheet');
    }

    /**
     * Delete a QA / Bug entry.
     */
    public function delete(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            Session::flash('error', 'Invalid entry ID.');
            redirectTo('bug-sheet');
        }

        (new BugReport())->delete($id);
        Session::flash('success', 'Entry #' . $id . ' deleted.');
        redirectTo('bug-sheet');
    }

    /**
     * Validate and normalize POST payload for store/update.
     */
    private function extractAndValidatePayload(): ?array
    {
        $projectId = (int) ($_POST['project_id'] ?? 0);
        $moduleName = trim($_POST['module_name'] ?? '');
        $pageName = trim($_POST['page_name'] ?? '');
        $inputData = trim($_POST['input_data'] ?? '');
        $expectedResults = trim($_POST['expected_results'] ?? '');
        $actualResults = trim($_POST['actual_results'] ?? '');
        $executionStatus = strtoupper(trim($_POST['execution_status'] ?? 'FAIL'));
        $bugSeverity = strtoupper(trim($_POST['bug_severity'] ?? 'MEDIUM'));
        $bugPriority = strtoupper(trim($_POST['bug_priority'] ?? 'MEDIUM'));
        $testedById = (int) ($_POST['tested_by_id'] ?? 0);
        $reportedToId = (int) ($_POST['reported_to_id'] ?? 0);
        $fixedById = (int) ($_POST['fixed_by_id'] ?? 0);
        $remarks = trim($_POST['remarks'] ?? '');

        if ($moduleName === '' || $pageName === '' || $expectedResults === '' || $actualResults === '') {
            Session::flash('error', 'Module, Page, Expected Results, and Actual Results are required.');
            return null;
        }

        if (!in_array($executionStatus, ['PASS', 'FAIL'], true)) {
            Session::flash('error', 'Execution Status must be Pass or Fail.');
            return null;
        }

        $levels = ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'];
        if (!in_array($bugSeverity, $levels, true) || !in_array($bugPriority, $levels, true)) {
            Session::flash('error', 'Invalid Bug Severity or Bug Priority.');
            return null;
        }

        return [
            'project_id' => $projectId > 0 ? $projectId : null,
            'module_name' => $moduleName,
            'page_name' => $pageName,
            'input_data' => $inputData !== '' ? $inputData : null,
            'expected_results' => $expectedResults,
            'actual_results' => $actualResults,
            'execution_status' => $executionStatus,
            'bug_severity' => $bugSeverity,
            'bug_priority' => $bugPriority,
            'tested_by_id' => $testedById > 0 ? $testedById : null,
            'reported_to_id' => $reportedToId > 0 ? $reportedToId : null,
            'fixed_by_id' => $fixedById > 0 ? $fixedById : null,
            'remarks' => $remarks !== '' ? $remarks : null
        ];
    }

    /**
     * Send in-app notifications when Reported To or Fixed By is assigned/changed.
     */
    private function dispatchAssignmentsNotifications(
        int $bugId,
        array $data,
        ?int $prevReportedTo,
        ?int $prevFixedBy
    ): void {
        $notifModel = new Notification();
        $actorName = Auth::user()['name'] ?? 'A team member';
        $projectLabel = 'General';

        if (!empty($data['project_id'])) {
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT project_name FROM projects WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $data['project_id']]);
            $pName = $stmt->fetchColumn();
            if ($pName) {
                $projectLabel = $pName;
            }
        }

        $newReportedTo = $data['reported_to_id'];
        if ($newReportedTo !== null && $newReportedTo !== $prevReportedTo) {
            $notifModel->create(
                $newReportedTo,
                'Bug Reported to You (#' . $bugId . ')',
                $actorName . ' reported a ' . ucfirst(strtolower($data['bug_severity'])) . ' issue on ' . $projectLabel . ' (' . $data['module_name'] . ' / ' . $data['page_name'] . ').',
                '/bug-sheet'
            );
        }

        $newFixedBy = $data['fixed_by_id'];
        if ($newFixedBy !== null && $newFixedBy !== $prevFixedBy) {
            $notifModel->create(
                $newFixedBy,
                'Bug Fixed By Assignment (#' . $bugId . ')',
                'Bug #' . $bugId . ' on ' . $projectLabel . ' (' . $data['module_name'] . ' / ' . $data['page_name'] . ') was marked Fixed By you (' . $actorName . ').',
                '/bug-sheet'
            );
        }
    }
}
