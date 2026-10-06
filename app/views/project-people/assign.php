<?php
$pageTitle = 'Assign Project Member';
?>

<div class="page-header">

    <div>
        <h1>Assign Project Member</h1>
        <p>Assign a team member to a project.</p>
    </div>

</div>

<div class="form-container">

    <form
        action="<?= url('/project-people/store') ?>"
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
                        <?= isset($_GET['project_id']) &&
                            (int) $_GET['project_id'] === (int) $project['id']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= htmlspecialchars(
                            $project['project_name']
                        ) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label for="user_id">
                Team Member <span class="required">*</span>
            </label>

            <select
                name="user_id"
                id="user_id"
                required
            >

                <option value="">
                    Select Member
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

            <label for="role">
                Role
            </label>

            <input
                type="text"
                name="role"
                id="role"
                placeholder="Example: Developer, Designer, Tester"
            >

        </div>

        <div class="form-actions">

            <a
                href="<?= url('/project-people') ?>"
                class="btn btn-secondary"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Assign Member
            </button>

        </div>

    </form>

</div>