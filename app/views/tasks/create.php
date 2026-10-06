<?php
$pageTitle = 'Add Task';
?>

<div class="page-header">

    <div>
        <h1>Add Task</h1>
        <p>Create a task under a project module.</p>
    </div>

</div>

<div class="form-container">

    <form
        action="<?= url('/tasks/store') ?>"
        method="POST"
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

                <option value="">
                    Select Module
                </option>

                <?php foreach ($modules as $module): ?>

                    <option
                        value="<?= (int) $module['id'] ?>"
                        <?= isset($_GET['module_id']) &&
                            (int) $_GET['module_id'] === (int) $module['id']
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
            ></textarea>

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
                    placeholder="Example: 5 days"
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
                    placeholder="Example: 4 days"
                >

            </div>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label for="status">
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                >

                    <option value="PENDING">
                        Pending
                    </option>

                    <option value="IN_PROGRESS">
                        In Progress
                    </option>

                    <option value="COMPLETED">
                        Completed
                    </option>

                    <option value="ON_HOLD">
                        On Hold
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label for="priority">
                    Priority
                </label>

                <select
                    name="priority"
                    id="priority"
                >

                    <option value="">
                        Not Set
                    </option>

                    <option value="LOW">
                        Low
                    </option>

                    <option value="MEDIUM">
                        Medium
                    </option>

                    <option value="HIGH">
                        High
                    </option>

                    <option value="URGENT">
                        Urgent
                    </option>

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
                    value="0"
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
            ></textarea>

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
                Save Task
            </button>

        </div>

    </form>

</div>