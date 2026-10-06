<?php
/**
 * MAR Solutions
 * Daily Work Reports - List
 */

$title = 'Daily Work Reports';

ob_start();
?>

<div class="page-header">

    <div>
        <h1>Daily Work Reports</h1>
        <p>View daily work completed by team members.</p>
    </div>

    <div>
        <a
            href="<?= url('/daily-work-reports/create') ?>"
            class="btn btn-primary"
        >
            Add Daily Report
        </a>
    </div>

</div>


<?php if (!empty($_SESSION['flash']['success'])): ?>

    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['flash']['success']) ?>
    </div>

    <?php unset($_SESSION['flash']['success']); ?>

<?php endif; ?>


<?php if (!empty($_SESSION['flash']['error'])): ?>

    <div class="alert alert-error">
        <?= htmlspecialchars($_SESSION['flash']['error']) ?>
    </div>

    <?php unset($_SESSION['flash']['error']); ?>

<?php endif; ?>


<div class="card">

    <?php if (empty($reports)): ?>

        <div class="empty-state">

            <p>No daily work reports found.</p>

            <a
                href="<?= url('/daily-work-reports/create') ?>"
                class="btn btn-primary"
            >
                Add First Report
            </a>

        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="data-table">

                <thead>

                    <tr>
                        <th>Date</th>
                        <th>Team Member</th>
                        <th>Task</th>
                        <th>Hours</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($reports as $report): ?>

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

                                <a
                                    href="<?= url(
                                        '/daily-work-reports/view?id=' .
                                        (int) $report['id']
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