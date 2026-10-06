<?php
$pageTitle = 'Member Report';
?>

<div class="page-header">

    <div>
        <h1>Member Report</h1>

        <p>
            <?= htmlspecialchars(
                $member['name'] ?? 'Member'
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
        <h2>Member Information</h2>
    </div>

    <div class="details-grid">

        <div class="detail-item">
            <strong>Name</strong>

            <span>
                <?= htmlspecialchars(
                    $member['name'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Email</strong>

            <span>
                <?= htmlspecialchars(
                    $member['email'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Role</strong>

            <span>
                <?= htmlspecialchars(
                    $member['role'] ?? '-'
                ) ?>
            </span>
        </div>

    </div>

</div>

<div class="section-card">

    <div class="section-header">
        <h2>Assigned Projects</h2>
    </div>

    <?php if (empty($projects)): ?>

        <div class="empty-state">
            <p>No projects are assigned to this member.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Project</th>
                        <th>Client</th>
                        <th>Project Type</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Progress</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($projects as $index => $project): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $project['project_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $project['client_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $project['project_type'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $project['role'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $project['status'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= (int) (
                                    $project['progress_percentage'] ?? 0
                                ) ?>%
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
            <p>No daily work reports found for this member.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Project</th>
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
                                    $report['project_name'] ?? '-'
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