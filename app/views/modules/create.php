<?php
$pageTitle = 'Add Module';
?>

<div class="page-header">

    <div>
        <h1>Add Module</h1>
        <p>Create a new module under a project.</p>
    </div>

</div>

<div class="form-container">

    <form
        action="<?= url('/modules/store') ?>"
        method="POST"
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

                <option value="">
                    Select Project
                </option>

                <?php foreach ($projects as $project): ?>

                    <option
                        value="<?= (int) $project['id'] ?>"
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

                <label for="actual_end_date">
                    Actual End Date
                </label>

                <input
                    type="date"
                    name="actual_end_date"
                    id="actual_end_date"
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

                    <option value="PLANNED">
                        Planned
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
                Save Module
            </button>

        </div>

    </form>

</div>