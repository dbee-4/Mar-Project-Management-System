<?php
$pageTitle = 'Task Details';
?>

<div class="page-header">

    <div>

        <h1>
            <?= htmlspecialchars(
                $task['task_name'] ?? 'Task'
            ) ?>
        </h1>

        <p>
            Task details and work information.
        </p>

    </div>

    <div>

        <a
            href="<?= url('/tasks/edit?id=' . (int) $task['id']) ?>"
            class="btn btn-secondary"
        >
            Edit
        </a>

        <a
            href="<?= url('/tasks') ?>"
            class="btn btn-primary"
        >
            Back to Tasks
        </a>

    </div>

</div>

<div class="details-card">

    <div class="details-grid">

        <div class="detail-item">

            <strong>Task Name</strong>

            <span>
                <?= htmlspecialchars(
                    $task['task_name'] ?? '-'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Project</strong>

            <span>
                <?= htmlspecialchars(
                    $task['project_name'] ?? '-'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Module</strong>

            <span>
                <?= htmlspecialchars(
                    $task['module_name'] ?? '-'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Assigned Member</strong>

            <span>
                <?= htmlspecialchars(
                    $task['user_name'] ?? 'Unassigned'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Start Date</strong>

            <span>
                <?= htmlspecialchars(
                    $task['start_date'] ?? '-'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Expected End Date</strong>

            <span>
                <?= htmlspecialchars(
                    $task['expected_end_date'] ?? '-'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Expected Duration</strong>

            <span>
                <?= htmlspecialchars(
                    $task['expected_duration'] ?? '-'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Actual Duration</strong>

            <span>
                <?= htmlspecialchars(
                    $task['actual_duration'] ?? '-'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Status</strong>

            <span>
                <?= htmlspecialchars(
                    $task['status'] ?? '-'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Priority</strong>

            <span>
                <?= htmlspecialchars(
                    $task['priority'] ?? '-'
                ) ?>
            </span>

        </div>

        <div class="detail-item">

            <strong>Progress</strong>

            <span>
                <?= (int) (
                    $task['progress_percentage'] ?? 0
                ) ?>%
            </span>

        </div>

    </div>

    <div class="detail-description">

        <strong>Description</strong>

        <p>
            <?= nl2br(
                htmlspecialchars(
                    $task['description'] ?? 'No description available.'
                )
            ) ?>
        </p>

    </div>

    <div class="detail-description">

        <strong>Remarks</strong>

        <p>
            <?= nl2br(
                htmlspecialchars(
                    $task['remarks'] ?? 'No remarks.'
                )
            ) ?>
        </p>

    </div>

</div>

<div class="section-card">

    <div class="section-header">

        <h2>Daily Work Reports</h2>

        <a
            href="<?= url('/daily-work-reports/create?task_id=' . (int) $task['id']) ?>"
            class="btn btn-primary"
        >
            Add Work Report
        </a>

    </div>

    <?php if (empty($dailyReports)): ?>

        <div class="empty-state">
            <p>No daily work reports have been added for this task.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Member</th>
                        <th>Hours</th>
                        <th>Status</th>
                        <th>Work Description</th>
                        <th>Action</th>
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

                            <td>

                                <a
                                    href="<?= url('/daily-work-reports/view?id=' . (int) $report['id']) ?>"
                                    class="btn btn-sm btn-info"
                                >
                                    View
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>