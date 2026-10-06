<?php
/**
 * MAR Solutions
 * Create Daily Work Report
 */

$title = 'Add Daily Work Report';

ob_start();
?>

<div class="page-header">

    <div>
        <h1>Add Daily Work Report</h1>
        <p>Record the work completed by a team member.</p>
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


<?php if (!empty($_SESSION['flash']['error'])): ?>

    <div class="alert alert-error">
        <?= htmlspecialchars($_SESSION['flash']['error']) ?>
    </div>

    <?php unset($_SESSION['flash']['error']); ?>

<?php endif; ?>


<div class="card">

    <form
        method="POST"
        action="<?= url('/daily-work-reports/store') ?>"
        class="form"
    >

        <div class="form-grid">

            <div class="form-group">

                <label for="report_date">
                    Date <span>*</span>
                </label>

                <input
                    type="date"
                    id="report_date"
                    name="report_date"
                    value="<?= htmlspecialchars(
                        $_SESSION['old']['report_date']
                        ?? date('Y-m-d')
                    ) ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="user_id">
                    Team Member <span>*</span>
                </label>

                <select
                    id="user_id"
                    name="user_id"
                    required
                >

                    <option value="">
                        Select Team Member
                    </option>

                    <?php foreach ($users ?? [] as $user): ?>

                        <option
                            value="<?= (int) $user['id'] ?>"
                            <?= (
                                (int) (
                                    $_SESSION['old']['user_id'] ?? 0
                                ) === (int) $user['id']
                            ) ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($user['name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="form-group">

                <label for="task_id">
                    Task <span>*</span>
                </label>

                <select
                    id="task_id"
                    name="task_id"
                    required
                >

                    <option value="">
                        Select Task
                    </option>

                    <?php foreach ($tasks ?? [] as $task): ?>

                        <option
                            value="<?= (int) $task['id'] ?>"
                            <?= (
                                (int) (
                                    $_SESSION['old']['task_id'] ?? 0
                                ) === (int) $task['id']
                            ) ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($task['task_name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="form-group">

                <label for="hours_spent">
                    Hours Spent
                </label>

                <input
                    type="number"
                    id="hours_spent"
                    name="hours_spent"
                    min="0"
                    step="0.25"
                    value="<?= htmlspecialchars(
                        $_SESSION['old']['hours_spent'] ?? ''
                    ) ?>"
                >

            </div>


            <div class="form-group">

                <label for="status">
                    Status <span>*</span>
                </label>

                <select
                    id="status"
                    name="status"
                    required
                >

                    <?php
                    $selectedStatus =
                        $_SESSION['old']['status'] ?? 'COMPLETED';
                    ?>

                    <option
                        value="PLANNED"
                        <?= $selectedStatus === 'PLANNED'
                            ? 'selected'
                            : '' ?>
                    >
                        Planned
                    </option>

                    <option
                        value="IN_PROGRESS"
                        <?= $selectedStatus === 'IN_PROGRESS'
                            ? 'selected'
                            : '' ?>
                    >
                        In Progress
                    </option>

                    <option
                        value="COMPLETED"
                        <?= $selectedStatus === 'COMPLETED'
                            ? 'selected'
                            : '' ?>
                    >
                        Completed
                    </option>

                </select>

            </div>


            <div class="form-group form-group-full">

                <label for="work_description">
                    Work Description <span>*</span>
                </label>

                <textarea
                    id="work_description"
                    name="work_description"
                    rows="5"
                    required
                    placeholder="Describe the work completed..."
                ><?= htmlspecialchars(
                    $_SESSION['old']['work_description'] ?? ''
                ) ?></textarea>

            </div>


            <div class="form-group form-group-full">

                <label for="remarks">
                    Remarks
                </label>

                <textarea
                    id="remarks"
                    name="remarks"
                    rows="4"
                    placeholder="Add any additional remarks..."
                ><?= htmlspecialchars(
                    $_SESSION['old']['remarks'] ?? ''
                ) ?></textarea>

            </div>

        </div>


        <div class="form-actions">

            <a
                href="<?= url('/daily-work-reports') ?>"
                class="btn"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Save Report
            </button>

        </div>

    </form>

</div>

<?php

unset($_SESSION['old']);

$content = ob_get_clean();

require VIEW_PATH . '/layouts/header.php';
require VIEW_PATH . '/layouts/navbar.php';
require VIEW_PATH . '/layouts/sidebar.php';

echo '<main class="main-content">';
echo $content;
echo '</main>';

require VIEW_PATH . '/layouts/footer.php';
?>