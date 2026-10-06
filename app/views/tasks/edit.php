<?php
$pageTitle = 'Edit Task';
?>

<div class="page-header">

    <div>
        <h1>Edit Task</h1>
        <p>Update task information.</p>
    </div>

</div>

<div class="form-container">

    <form
        action="<?= url('/tasks/update') ?>"
        method="POST"
    >

        <input
            type="hidden"
            name="id"
            value="<?= (int) $task['id'] ?>"
        >

        <div class="form-group">

            <label for="module_id">
                Module <span class="required">*</span>
            </label>

            <select
                name="module_id"
                id="module_id"
                required
            >

                <?php foreach ($modules as $module): ?>

                    <option
                        value="<?= (int) $module['id'] ?>"
                        <?= (int) $module['id'] === (int) $task['module_id']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= htmlspecialchars(
                            $module['module_name']
                        ) ?>
                        -
                        <?= htmlspecialchars(
                            $module['project_name'] ?? ''
                        ) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label for="user_id">
                Assigned Member
            </label>

            <select
                name="user_id"
                id="user_id"
            >

                <option value="">
                    Unassigned
                </option>

                <?php foreach ($users as $user): ?>

                    <option
                        value="<?= (int) $user['id'] ?>"
                        <?= isset($task['user_id']) &&
                            (int) $task['user_id'] === (int) $user['id']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= htmlspecialchars(
                            $user['name']
                        ) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label for="task_name">
                Task Name <span class="required">*</span>
            </label>

            <input
                type="text"
                name="task_name"
                id="task_name"
                value="<?= htmlspecialchars(
                    $task['task_name'] ?? ''
                ) ?>"
                required
            >

        </div>

        <div class="form-group">

            <label for="description">
                Description
            </label>

            <textarea
                name="description"
                id="description"
                rows="4"
            ><?= htmlspecialchars(
                $task['description'] ?? ''
            ) ?></textarea>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label for="start_date">
                    Start Date
                </label>

                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    value="<?= htmlspecialchars(
                        $task['start_date'] ?? ''
                    ) ?>"
                >

            </div>

            <div class="form-group">

                <label for="expected_end_date">
                    Expected End Date
                </label>

                <input
                    type="date"
                    name="expected_end_date"
                    id="expected_end_date"
                    value="<?= htmlspecialchars(
                        $task['expected_end_date'] ?? ''
                    ) ?>"
                >

            </div>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label for="expected_duration">
                    Expected Duration
                </label>

                <input
                    type="text"
                    name="expected_duration"
                    id="expected_duration"
                    value="<?= htmlspecialchars(
                        $task['expected_duration'] ?? ''
                    ) ?>"
                >

            </div>

            <div class="form-group">

                <label for="actual_duration">
                    Actual Duration
                </label>

                <input
                    type="text"
                    name="actual_duration"
                    id="actual_duration"
                    value="<?= htmlspecialchars(
                        $task['actual_duration'] ?? ''
                    ) ?>"
                >

            </div>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label for="status">
                    Status
                </label>

                <?php
                $statuses = [
                    'PENDING' => 'Pending',
                    'IN_PROGRESS' => 'In Progress',
                    'COMPLETED' => 'Completed',
                    'ON_HOLD' => 'On Hold'
                ];
                ?>

                <select
                    name="status"
                    id="status"
                >

                    <?php foreach ($statuses as $value => $label): ?>

                        <option
                            value="<?= $value ?>"
                            <?= ($task['status'] ?? '') === $value
                                ? 'selected'
                                : '' ?>
                        >
                            <?= $label ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label for="priority">
                    Priority
                </label>

                <?php
                $priorities = [
                    'LOW' => 'Low',
                    'MEDIUM' => 'Medium',
                    'HIGH' => 'High',
                    'URGENT' => 'Urgent'
                ];
                ?>

                <select
                    name="priority"
                    id="priority"
                >

                    <option
                        value=""
                        <?= empty($task['priority'])
                            ? 'selected'
                            : '' ?>
                    >
                        Not Set
                    </option>

                    <?php foreach ($priorities as $value => $label): ?>

                        <option
                            value="<?= $value ?>"
                            <?= ($task['priority'] ?? '') === $value
                                ? 'selected'
                                : '' ?>
                        >
                            <?= $label ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label for="progress_percentage">
                    Progress (%)
                </label>

                <input
                    type="number"
                    name="progress_percentage"
                    id="progress_percentage"
                    min="0"
                    max="100"
                    value="<?= (int) (
                        $task['progress_percentage'] ?? 0
                    ) ?>"
                >

            </div>

        </div>

        <div class="form-group">

            <label for="remarks">
                Remarks
            </label>

            <textarea
                name="remarks"
                id="remarks"
                rows="3"
            ><?= htmlspecialchars(
                $task['remarks'] ?? ''
            ) ?></textarea>

        </div>

        <div class="form-actions">

            <a
                href="<?= url('/tasks') ?>"
                class="btn btn-secondary"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Update Task
            </button>

        </div>

    </form>

</div>