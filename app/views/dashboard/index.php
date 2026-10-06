<?php
/**
 * MAR Solutions
 * Dashboard
 */

$title = 'Dashboard';

ob_start();
?>

<div class="page-header">

    <div>
        <h1>Dashboard</h1>
        <p>Overview of MAR Solutions projects and activities.</p>
    </div>

</div>


<!-- Summary Cards -->

<div class="dashboard-grid">

    <div class="dashboard-card">

        <div class="dashboard-card-content">

            <h3>Total Projects</h3>

            <p class="dashboard-number">
                <?= (int) ($stats['total_projects'] ?? 0) ?>
            </p>

        </div>

        <a href="<?= url('/projects') ?>">
            View Projects
        </a>

    </div>


    <div class="dashboard-card">

        <div class="dashboard-card-content">

            <h3>Active Projects</h3>

            <p class="dashboard-number">
                <?= (int) ($stats['active_projects'] ?? 0) ?>
            </p>

        </div>

        <a href="<?= url('/projects') ?>">
            View Active Projects
        </a>

    </div>


    <div class="dashboard-card">

        <div class="dashboard-card-content">

            <h3>Completed Projects</h3>

            <p class="dashboard-number">
                <?= (int) ($stats['completed_projects'] ?? 0) ?>
            </p>

        </div>

        <a href="<?= url('/projects') ?>">
            View Completed Projects
        </a>

    </div>


    <div class="dashboard-card">

        <div class="dashboard-card-content">

            <h3>Total Clients</h3>

            <p class="dashboard-number">
                <?= (int) ($stats['total_clients'] ?? 0) ?>
            </p>

        </div>

        <a href="<?= url('/clients') ?>">
            View Clients
        </a>

    </div>

</div>


<!-- Task Summary -->

<div class="dashboard-grid">

    <div class="dashboard-card">

        <div class="dashboard-card-content">

            <h3>Total Tasks</h3>

            <p class="dashboard-number">
                <?= (int) ($stats['total_tasks'] ?? 0) ?>
            </p>

        </div>

        <a href="<?= url('/tasks') ?>">
            View Tasks
        </a>

    </div>


    <div class="dashboard-card">

        <div class="dashboard-card-content">

            <h3>Pending Tasks</h3>

            <p class="dashboard-number">
                <?= (int) ($stats['pending_tasks'] ?? 0) ?>
            </p>

        </div>

        <a href="<?= url('/tasks') ?>">
            View Pending Tasks
        </a>

    </div>


    <div class="dashboard-card">

        <div class="dashboard-card-content">

            <h3>Completed Tasks</h3>

            <p class="dashboard-number">
                <?= (int) ($stats['completed_tasks'] ?? 0) ?>
            </p>

        </div>

        <a href="<?= url('/tasks') ?>">
            View Completed Tasks
        </a>

    </div>


    <div class="dashboard-card">

        <div class="dashboard-card-content">

            <h3>Daily Reports</h3>

            <p class="dashboard-number">
                <?= (int) ($stats['daily_reports'] ?? 0) ?>
            </p>

        </div>

        <a href="<?= url('/daily-work-reports') ?>">
            View Daily Reports
        </a>

    </div>

</div>


<!-- Recent Projects -->

<div class="card">

    <div class="card-header">

        <h2>Recent Projects</h2>

        <a
            href="<?= url('/projects') ?>"
            class="btn btn-sm"
        >
            View All
        </a>

    </div>


    <?php if (empty($recentProjects)): ?>

        <div class="empty-state">

            <p>No projects found.</p>

            <a
                href="<?= url('/projects/create') ?>"
                class="btn btn-primary"
            >
                Add Project
            </a>

        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="data-table">

                <thead>

                    <tr>
                        <th>Project</th>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($recentProjects as $project): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $project['project_name']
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
                                    $project['status'] ?? '-'
                                ) ?>
                            </td>

                            <td>

                                <?= (float) (
                                    $project['progress_percentage'] ?? 0
                                ) ?>%

                            </td>

                            <td>

                                <a
                                    href="<?= url(
                                        '/projects/view?id=' .
                                        (int) $project['id']
                                    ) ?>"
                                    class="btn btn-sm"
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


<!-- Recent Daily Work -->

<div class="card">

    <div class="card-header">

        <h2>Recent Daily Work Reports</h2>

        <a
            href="<?= url('/daily-work-reports') ?>"
            class="btn btn-sm"
        >
            View All
        </a>

    </div>


    <?php if (empty($recentReports)): ?>

        <div class="empty-state">
            <p>No daily work reports found.</p>
        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="data-table">

                <thead>

                    <tr>
                        <th>Date</th>
                        <th>Member</th>
                        <th>Task</th>
                        <th>Hours</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($recentReports as $report): ?>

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

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<?php

$content = ob_get_clean();

require VIEW_PATH . '/layouts/header.php';
require VIEW_PATH . '/layouts/navbar.php';
require VIEW_PATH . '/layouts/sidebar.php';

echo '<main class="main-content">';
echo $content;
echo '</main>';

require VIEW_PATH . '/layouts/footer.php';

?>