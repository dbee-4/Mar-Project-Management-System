<?php
$pageTitle = 'Edit Module';
?>

<div class="page-header">

    <div>
        <h1>Edit Module</h1>
        <p>Update module information.</p>
    </div>

</div>

<div class="form-container">

    <form
        action="<?= url('/modules/update') ?>"
        method="POST"
    >

        <input
            type="hidden"
            name="id"
            value="<?= (int) $module['id'] ?>"
        >

        <div class="form-group">

            <label for="project_id">
                Project <span class="required">*</span>
            </label>

            <select
                name="project_id"
                id="project_id"
                required
            >

                <?php foreach ($projects as $project): ?>

                    <option
                        value="<?= (int) $project['id'] ?>"
                        <?= (int) $project['id'] === (int) $module['project_id']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= htmlspecialchars($project['project_name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label for="module_name">
                Module Name <span class="required">*</span>
            </label>

            <input
                type="text"
                name="module_name"
                id="module_name"
                value="<?= htmlspecialchars($module['module_name'] ?? '') ?>"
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
            ><?= htmlspecialchars($module['description'] ?? '') ?></textarea>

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
                    value="<?= htmlspecialchars($module['start_date'] ?? '') ?>"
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
                    value="<?= htmlspecialchars($module['expected_end_date'] ?? '') ?>"
                >

            </div>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label for="actual_end_date">
                    Actual End Date
                </label>

                <input
                    type="date"
                    name="actual_end_date"
                    id="actual_end_date"
                    value="<?= htmlspecialchars($module['actual_end_date'] ?? '') ?>"
                >

            </div>

            <div class="form-group">

                <label for="status">
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                >

                    <option
                        value="PLANNED"
                        <?= ($module['status'] ?? '') === 'PLANNED'
                            ? 'selected'
                            : '' ?>
                    >
                        Planned
                    </option>

                    <option
                        value="IN_PROGRESS"
                        <?= ($module['status'] ?? '') === 'IN_PROGRESS'
                            ? 'selected'
                            : '' ?>
                    >
                        In Progress
                    </option>

                    <option
                        value="COMPLETED"
                        <?= ($module['status'] ?? '') === 'COMPLETED'
                            ? 'selected'
                            : '' ?>
                    >
                        Completed
                    </option>

                    <option
                        value="ON_HOLD"
                        <?= ($module['status'] ?? '') === 'ON_HOLD'
                            ? 'selected'
                            : '' ?>
                    >
                        On Hold
                    </option>

                </select>

            </div>

        </div>

        <div class="form-actions">

            <a
                href="<?= url('/modules') ?>"
                class="btn btn-secondary"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Update Module
            </button>

        </div>

    </form>

</div>