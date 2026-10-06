<?php
$pageTitle = 'Project Report';
?>

<div class="page-header">

    <div>
        <h1>Project Report</h1>

        <p>
            <?= htmlspecialchars(
                $project['project_name'] ?? 'Project'
            ) ?>
        </p>
    </div>

    <div>

        <button
            type="button"
            class="btn btn-secondary"
            onclick="window.print()"
        >
            Print Report
        </button>

        <a
            href="<?= url('/reports') ?>"
            class="btn btn-primary"
        >
            Back to Reports
        </a>

    </div>

</div>

<div class="section-card">

    <div class="section-header">
        <h2>Project Information</h2>
    </div>

    <div class="details-grid">

        <div class="detail-item">
            <strong>Project Name</strong>
            <span>
                <?= htmlspecialchars(
                    $project['project_name'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Project Code</strong>
            <span>
                <?= htmlspecialchars(
                    $project['project_code'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Client</strong>
            <span>
                <?= htmlspecialchars(
                    $project['client_name'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Project Type</strong>
            <span>
                <?= htmlspecialchars(
                    $project['project_type'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Status</strong>
            <span>
                <?= htmlspecialchars(
                    $project['status'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Progress</strong>
            <span>
                <?= (int) (
                    $project['progress_percentage'] ?? 0
                ) ?>%
            </span>
        </div>

        <div class="detail-item">
            <strong>Start Date</strong>
            <span>
                <?= htmlspecialchars(
                    $project['start_date'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Expected End Date</strong>
            <span>
                <?= htmlspecialchars(
                    $project['expected_end_date'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Actual End Date</strong>
            <span>
                <?= htmlspecialchars(
                    $project['actual_end_date'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Project Manager</strong>
            <span>
                <?= htmlspecialchars(
                    $project['project_manager'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Director</strong>
            <span>
                <?= htmlspecialchars(
                    $project['director'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Staff Coordinator</strong>
            <span>
                <?= htmlspecialchars(
                    $project['staff_coordinator'] ?? '-'
                ) ?>
            </span>
        </div>

    </div>

</div>

<div class="section-card">

    <div class="section-header">
        <h2>Description</h2>
    </div>

    <p>
        <?= nl2br(
            htmlspecialchars(
                $project['description'] ?? 'No description available.'
            )
        ) ?>
    </p>

</div>

<div class="section-card">

    <div class="section-header">
        <h2>Project Members</h2>
    </div>

    <?php if (empty($people)): ?>

        <div class="empty-state">
            <p>No members assigned to this project.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member</th>
                        <th>Role</th>
                        <th>Assigned Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($people as $index => $person): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $person['user_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $person['role'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $person['assigned_date'] ?? '-'
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<div class="section-card">

    <div class="section-header">
        <h2>Modules</h2>
    </div>

    <?php if (empty($modules)): ?>

        <div class="empty-state">
            <p>No modules found for this project.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Module</th>
                        <th>Start Date</th>
                        <th>Expected End</th>
                        <th>Actual End</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($modules as $index => $module): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $module['module_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $module['start_date'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $module['expected_end_date'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $module['actual_end_date'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $module['status'] ?? '-'
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<div class="section-card">

    <div class="section-header">
        <h2>Tasks</h2>
    </div>

    <?php if (empty($tasks)): ?>

        <div class="empty-state">
            <p>No tasks found for this project.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Task</th>
                        <th>Module</th>
                        <th>Assigned To</th>
                        <th>Expected Duration</th>
                        <th>Actual Duration</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($tasks as $index => $task): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $task['task_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $task['module_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $task['user_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $task['expected_duration'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $task['actual_duration'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $task['status'] ?? '-'
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<div class="section-card">

    <div class="section-header">
        <h2>Daily Work Reports</h2>
    </div>

    <?php if (empty($dailyReports)): ?>

        <div class="empty-state">
            <p>No daily work reports found.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Member</th>
                        <th>Task</th>
                        <th>Hours</th>
                        <th>Status</th>
                        <th>Work Description</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($dailyReports as $report): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $report['report_date'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $report['user_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $report['task_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $report['hours_spent'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $report['status'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $report['work_description'] ?? '-'
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>