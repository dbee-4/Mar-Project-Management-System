<?php
/**
 * MAR Solutions
 * View Daily Work Report
 */

$title = 'Daily Work Report';

ob_start();
?>

<div class="page-header">

    <div>
        <h1>Daily Work Report</h1>
        <p>View the details of the submitted work report.</p>
    </div>

    <div>
        <a
            href="<?= url('/daily-work-reports') ?>"
            class="btn"
        >
            Back to Reports
        </a>
    </div>

</div>


<div class="card">

    <div class="details-grid">

        <div class="detail-item">

            <strong>Report Date</strong>

            <span>
                <?= htmlspecialchars(
                    $report['report_date'] ?? '-'
                ) ?>
            </span>

        </div>


        <div class="detail-item">

            <strong>Team Member</strong>

            <span>
                <?= htmlspecialchars(
                    $report['user_name'] ?? '-'
                ) ?>
            </span>

        </div>


        <div class="detail-item">

            <strong>Task</strong>

            <span>
                <?= htmlspecialchars(
                    $report['task_name'] ?? '-'
                ) ?>
            </span>

        </div>


        <div class="detail-item">

            <strong>Hours Spent</strong>

            <span>
                <?= htmlspecialchars(
                    $report['hours_spent'] ?? '-'
                ) ?>
            </span>

        </div>


        <div class="detail-item">

            <strong>Status</strong>

            <span>
                <?= htmlspecialchars(
                    $report['status'] ?? '-'
                ) ?>
            </span>

        </div>


        <div class="detail-item detail-item-full">

            <strong>Work Description</strong>

            <span>
                <?= nl2br(
                    htmlspecialchars(
                        $report['work_description'] ?? '-'
                    )
                ) ?>
            </span>

        </div>


        <div class="detail-item detail-item-full">

            <strong>Remarks</strong>

            <span>
                <?= nl2br(
                    htmlspecialchars(
                        $report['remarks'] ?? '-'
                    )
                ) ?>
            </span>

        </div>

    </div>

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