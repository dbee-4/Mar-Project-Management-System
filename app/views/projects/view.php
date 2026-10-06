<?php
$pageTitle = 'Project Details';
?>

<div class="page-header">

    <div>
        <h1>
            <?= htmlspecialchars(
                $project['project_name'] ?? 'Project'
            ) ?>
        </h1>

        <p>
            Project details, modules, members, tasks, and documents.
        </p>
    </div>

    <div>

        <a
            href="<?= url('/projects/edit?id=' . (int) $project['id']) ?>"
            class="btn btn-secondary"
        >
            Edit
        </a>

        <a
            href="<?= url('/projects') ?>"
            class="btn btn-primary"
        >
            Back to Projects
        </a>

    </div>

</div>

<div class="details-card">

    <div class="details-grid">

        <div class="detail-item">
            <strong>Project Code</strong>
            <span>
                <?= htmlspecialchars(
                    $project['project_code'] ?? '-'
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
            <strong>Client</strong>
            <span>
                <?= htmlspecialchars(
                    $project['client_name'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Project Received From</strong>
            <span>
                <?= htmlspecialchars(
                    $project['reception_source'] ?? '-'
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

        <div class="detail-item">
            <strong>Project Manager</strong>
            <span>
                <?= htmlspecialchars(
                    $project['project_manager'] ?? '-'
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
            <strong>Priority</strong>
            <span>
                <?= htmlspecialchars(
                    $project['priority'] ?? '-'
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
            <strong>Expected Duration</strong>
            <span>
                <?= htmlspecialchars(
                    $project['expected_duration'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Actual Duration</strong>
            <span>
                <?= htmlspecialchars(
                    $project['actual_duration'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Budget / Cost</strong>
            <span>
                <?= htmlspecialchars(
                    $project['budget'] ?? '-'
                ) ?>
            </span>
        </div>

        <div class="detail-item">
            <strong>Technology Stack</strong>
            <span>
                <?= htmlspecialchars(
                    $project['tech_stack'] ?? '-'
                ) ?>
            </span>
        </div>

    </div>

    <div class="detail-description">

        <strong>Purpose / Objectives</strong>

        <p>
            <?= nl2br(
                htmlspecialchars(
                    $project['purpose'] ?? 'Not provided.'
                )
            ) ?>
        </p>

    </div>

    <div class="detail-description">

        <strong>Scope</strong>

        <p>
            <?= nl2br(
                htmlspecialchars(
                    $project['scope'] ?? 'Not provided.'
                )
            ) ?>
        </p>

    </div>

    <div class="detail-description">

        <strong>Description</strong>

        <p>
            <?= nl2br(
                htmlspecialchars(
                    $project['description'] ?? 'Not provided.'
                )
            ) ?>
        </p>

    </div>

</div>

<div class="section-card">

    <div class="section-header">

        <h2>Project Members</h2>

        <a
            href="<?= url('/project-people/assign?project_id=' . (int) $project['id']) ?>"
            class="btn btn-primary"
        >
            Assign Member
        </a>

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
                        <th>Member</th>
                        <th>Role</th>
                        <th>Assigned Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($people as $person): ?>

                        <tr>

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

        <a
            href="<?= url('/modules/create?project_id=' . (int) $project['id']) ?>"
            class="btn btn-primary"
        >
            Add Module
        </a>

    </div>

    <?php if (empty($modules)): ?>

        <div class="empty-state">
            <p>No modules have been added to this project.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Start Date</th>
                        <th>Expected End</th>
                        <th>Actual End</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($modules as $module): ?>

                        <tr>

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

                            <td>

                                <a
                                    href="<?= url('/modules/view?id=' . (int) $module['id']) ?>"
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

<div class="section-card">

    <div class="section-header">

        <h2>Documents</h2>

        <a
            href="<?= url('/documents/upload?project_id=' . (int) $project['id']) ?>"
            class="btn btn-primary"
        >
            Upload Document
        </a>

    </div>

    <p>
        Project documents can be managed from the Documents section.
    </p>

</div>

<div class="section-card">

    <div class="section-header">

        <h2>Project Report</h2>

        <a
            href="<?= url('/reports/project?id=' . (int) $project['id']) ?>"
            class="btn btn-primary"
        >
            View Full Report
        </a>

    </div>

    <p>
        View the complete project report including members,
        modules, tasks, and work information.
    </p>

</div>