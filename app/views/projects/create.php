<?php
$pageTitle = 'Add Project';
?>

<div class="page-header">

    <div>
        <h1>Add Project</h1>
        <p>Create a historical, active, or future project.</p>
    </div>

</div>

<div class="form-container">

    <form
        action="<?= url('/projects/store') ?>"
        method="POST"
    >

        <div class="form-row">

            <div class="form-group">

                <label for="project_code">
                    Project Code
                </label>

                <input
                    type="text"
                    name="project_code"
                    id="project_code"
                    value="<?= htmlspecialchars(
                        $_POST['project_code'] ?? ''
                    ) ?>"
                >

            </div>

            <div class="form-group">

                <label for="project_type">
                    Project Type <span class="required">*</span>
                </label>

                <select
                    name="project_type"
                    id="project_type"
                    required
                >

                    <option value="">
                        Select Type
                    </option>

                    <option value="PAST">
                        Historical / Past
                    </option>

                    <option value="FUTURE">
                        Active / Future
                    </option>

                </select>

            </div>

        </div>

        <div class="form-group">

            <label for="project_name">
                Project Name <span class="required">*</span>
            </label>

            <input
                type="text"
                name="project_name"
                id="project_name"
                required
            >

        </div>

        <div class="form-group">

            <label for="client_id">
                Client <span class="required">*</span>
            </label>

            <select
                name="client_id"
                id="client_id"
                required
            >

                <option value="">
                    Select Client
                </option>

                <?php foreach ($clients as $client): ?>

                    <option
                        value="<?= (int) $client['id'] ?>"
                    >
                        <?= htmlspecialchars(
                            $client['client_name']
                        ) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label for="reception_source">
                Project Received From
            </label>

            <input
                type="text"
                name="reception_source"
                id="reception_source"
                placeholder="Person who brought or received the project"
            >

        </div>

        <div class="form-row">

            <div class="form-group">

                <label for="director">
                    Director
                </label>

                <input
                    type="text"
                    name="director"
                    id="director"
                    placeholder="Director name"
                >

            </div>

            <div class="form-group">

                <label for="staff_coordinator">
                    Staff Coordinator
                </label>

                <input
                    type="text"
                    name="staff_coordinator"
                    id="staff_coordinator"
                >

            </div>

        </div>

        <div class="form-group">

            <label for="project_manager">
                Project Manager
            </label>

            <input
                type="text"
                name="project_manager"
                id="project_manager"
            >

        </div>

        <div class="form-group">

            <label for="purpose">
                Purpose / Objectives
            </label>

            <textarea
                name="purpose"
                id="purpose"
                rows="4"
            ></textarea>

        </div>

        <div class="form-group">

            <label for="scope">
                Scope
            </label>

            <textarea
                name="scope"
                id="scope"
                rows="4"
            ></textarea>

        </div>

        <div class="form-group">

            <label for="description">
                Description
            </label>

            <textarea
                name="description"
                id="description"
                rows="5"
                placeholder="For historical projects, briefly describe what was developed."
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

                    <option value="PLANNED">
                        Planned
                    </option>

                    <option value="IN_PROGRESS">
                        In Progress
                    </option>

                    <option value="ON_HOLD">
                        On Hold
                    </option>

                    <option value="COMPLETED">
                        Completed
                    </option>

                    <option value="CANCELLED">
                        Cancelled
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

        <div class="form-row">

            <div class="form-group">

                <label for="expected_duration">
                    Expected Duration
                </label>

                <input
                    type="text"
                    name="expected_duration"
                    id="expected_duration"
                    placeholder="Example: 30 days"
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
                    placeholder="Example: 28 days"
                >

            </div>

        </div>

        <div class="form-group">

            <label for="tech_stack">
                Technology Stack
            </label>

            <textarea
                name="tech_stack"
                id="tech_stack"
                rows="3"
                placeholder="Example: PHP, MySQL, JavaScript"
            ></textarea>

        </div>

        <div class="form-group">

            <label for="budget">
                Budget / Cost
            </label>

            <input
                type="number"
                name="budget"
                id="budget"
                min="0"
                step="0.01"
            >

        </div>

        <div class="form-actions">

            <a
                href="<?= url('/projects') ?>"
                class="btn btn-secondary"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Save Project
            </button>

        </div>

    </form>

</div>