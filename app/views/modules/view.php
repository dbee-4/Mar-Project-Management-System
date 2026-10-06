<?php
$pageTitle = 'Module Details';
?>

<div class="page-header">

    <div>
        <h1>
            <?= htmlspecialchars($module['module_name'] ?? 'Module') ?>
        </h1>

        <p>
            Module details and assigned members.
        </p>
    </div>

    <div>

        <a
            href="<?= url('/modules/edit?id=' . (int) $module['id']) ?>"
            class="btn btn-secondary"
        >
            Edit
        </a>

        <a
            href="<?= url('/modules') ?>"
            class="btn btn-primary"
        >
            Back to Modules
        </a>

    </div>

</div>

<div class="details-card">

    <div class="details-grid">

        <div class="detail-item">
            <strong>Project</strong>

            <span>
                <?= htmlspecialchars(
                    $module['project_name'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Module Name</strong>

            <span>
                <?= htmlspecialchars(
                    $module['module_name'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Start Date</strong>

            <span>
                <?= htmlspecialchars(
                    $module['start_date'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Expected End Date</strong>

            <span>
                <?= htmlspecialchars(
                    $module['expected_end_date'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Actual End Date</strong>

            <span>
                <?= htmlspecialchars(
                    $module['actual_end_date'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Status</strong>

            <span>
                <?= htmlspecialchars(
                    $module['status'] ?? '-'
                ) ?>
            </span>
        </div>

    </div>

    <div class="detail-description">

        <strong>Description</strong>

        <p>
            <?= nl2br(
                htmlspecialchars(
                    $module['description'] ?? 'No description available.'
                )
            ) ?>
        </p>

    </div>

</div>

<div class="section-card">

    <div class="section-header">

        <h2>Assigned Members</h2>

        <a
            href="<?= url('/module-assignments?module_id=' . (int) $module['id']) ?>"
            class="btn btn-primary"
        >
            Manage Assignments
        </a>

    </div>

    <?php if (empty($assignments)): ?>

        <div class="empty-state">
            <p>No members are assigned to this module.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member</th>
                        <th>Assigned Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($assignments as $index => $assignment): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $assignment['user_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $assignment['assigned_date'] ?? '-'
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>