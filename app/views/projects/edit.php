<?php
$pageTitle = 'Edit Project';
?>

<div class="page-header">

    <div>
        <h1>Edit Project</h1>
        <p>Update project information.</p>
    </div>

</div>

<div class="form-container">

    <form
        action="<?= url('/projects/update') ?>"
        method="POST"
    >

        <input
            type="hidden"
            name="id"
            value="<?= (int) $project['id'] ?>"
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
                        $project['project_code'] ?? ''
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

                    <option
                        value="PAST"
                        <?= ($project['project_type'] ?? '') === 'PAST'
                            ? 'selected'
                            : '' ?>
                    >
                        Historical / Past
                    </option>

                    <option
                        value="FUTURE"
                        <?= ($project['project_type'] ?? '') === 'FUTURE'
                            ? 'selected'
                            : '' ?>
                    >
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
                value="<?= htmlspecialchars(
                    $project['project_name'] ?? ''
                ) ?>"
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

                <?php foreach ($clients as $client): ?>

                    <option
                        value="<?= (int) $client['id'] ?>"
                        <?= (int) $client['id'] === (int) $project['client_id']
                            ? 'selected'
                            : '' ?>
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
                value="<?= htmlspecialchars(
                    $project['reception_source'] ?? ''
                ) ?>"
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
                    value="<?= htmlspecialchars(
                        $project['director'] ?? ''
                    ) ?>"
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
                    value="<?= htmlspecialchars(
                        $project['staff_coordinator'] ?? ''
                    ) ?>"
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
                value="<?= htmlspecialchars(
                    $project['project_manager'] ?? ''
                ) ?>"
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
            ><?= htmlspecialchars(
                $project['purpose'] ?? ''
            ) ?></textarea>

        </div>

        <div class="form-group">

            <label for="scope">
                Scope
            </label>

            <textarea
                name="scope"
                id="scope"
                rows="4"
            ><?= htmlspecialchars(
                $project['scope'] ?? ''
            ) ?></textarea>

        </div>

        <div class="form-group">

            <label for="description">
                Description
            </label>

            <textarea
                name="description"
                id="description"
                rows="5"
            ><?= htmlspecialchars(
                $project['description'] ?? ''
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
                        $project['start_date'] ?? ''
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
                        $project['expected_end_date'] ?? ''
                    ) ?>"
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
                    value="<?= htmlspecialchars(
                        $project['actual_end_date'] ?? ''
                    ) ?>"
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

                    <?php
                    $statuses = [
                        'PLANNED' => 'Planned',
                        'IN_PROGRESS' => 'In Progress',
                        'ON_HOLD' => 'On Hold',
                        'COMPLETED' => 'Completed',
                        'CANCELLED' => 'Cancelled'
                    ];
                    ?>

                    <?php foreach ($statuses as $value => $label): ?>

                        <option
                            value="<?= $value ?>"
                            <?= ($project['status'] ?? '') === $value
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

                <select
                    name="priority"
                    id="priority"
                >

                    <option
                        value=""
                        <?= empty($project['priority'])
                            ? 'selected'
                            : '' ?>
                    >
                        Not Set
                    </option>

                    <?php
                    $priorities = [
                        'LOW' => 'Low',
                        'MEDIUM' => 'Medium',
                        'HIGH' => 'High',
                        'URGENT' => 'Urgent'
                    ];
                    ?>

                    <?php foreach ($priorities as $value => $label): ?>

                        <option
                            value="<?= $value ?>"
                            <?= ($project['priority'] ?? '') === $value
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
                        $project['progress_percentage'] ?? 0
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
                        $project['expected_duration'] ?? ''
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
                        $project['actual_duration'] ?? ''
                    ) ?>"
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
            ><?= htmlspecialchars(
                $project['tech_stack'] ?? ''
            ) ?></textarea>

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
                value="<?= htmlspecialchars(
                    $project['budget'] ?? ''
                ) ?>"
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
                Update Project
            </button>

        </div>

    </form>

</div>