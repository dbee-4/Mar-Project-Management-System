<?php
$pageTitle = 'Projects';
?>

<div class="page-header">

    <div>
        <h1>Projects</h1>
        <p>Manage historical, active, and future projects.</p>
    </div>

    <div>
        <a
            href="<?= url('/projects/create') ?>"
            class="btn btn-primary"
        >
            Add Project
        </a>
    </div>

</div>

<?php if (empty($projects)): ?>

    <div class="empty-state">
        <h3>No projects found</h3>
        <p>There are no projects available yet.</p>
    </div>

<?php else: ?>

    <div class="table-container">

        <table class="data-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Project</th>
                    <th>Client</th>
                    <th>Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Progress</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($projects as $index => $project): ?>

                    <tr>

                        <td>
                            <?= $index + 1 ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $project['project_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $project['client_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $project['project_type'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $project['start_date'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $project['actual_end_date']
                                ?? $project['expected_end_date']
                                ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $project['status'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= (int) ($project['progress_percentage'] ?? 0) ?>%
                        </td>

                        <td class="action-buttons">

                            <a
                                href="<?= url('/projects/view?id=' . (int) $project['id']) ?>"
                                class="btn btn-sm btn-info"
                            >
                                View
                            </a>

                            <a
                                href="<?= url('/projects/edit?id=' . (int) $project['id']) ?>"
                                class="btn btn-sm btn-secondary"
                            >
                                Edit
                            </a>

                            <form
                                action="<?= url('/projects/delete') ?>"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to delete this project?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $project['id'] ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-sm btn-danger"
                                >
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

<?php endif; ?>