<?php
$pageTitle = 'Modules';
?>

<div class="page-header">

    <div>
        <h1>Modules</h1>
        <p>Manage modules under projects.</p>
    </div>

    <div>
        <a
            href="<?= url('/modules/create') ?>"
            class="btn btn-primary"
        >
            Add Module
        </a>
    </div>

</div>

<?php if (empty($modules)): ?>

    <div class="empty-state">
        <h3>No modules found</h3>
        <p>There are no modules available yet.</p>
    </div>

<?php else: ?>

    <div class="table-container">

        <table class="data-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Module</th>
                    <th>Project</th>
                    <th>Start Date</th>
                    <th>Expected End</th>
                    <th>Actual End</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($modules as $index => $module): ?>

                    <tr>

                        <td>
                            <?= $index + 1 ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $module['module_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $module['project_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $module['start_date'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $module['expected_end_date'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $module['actual_end_date'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $module['status'] ?? '-'
                            ) ?>
                        </td>

                        <td class="action-buttons">

                            <a
                                href="<?= url('/modules/view?id=' . (int) $module['id']) ?>"
                                class="btn btn-sm btn-info"
                            >
                                View
                            </a>

                            <a
                                href="<?= url('/modules/edit?id=' . (int) $module['id']) ?>"
                                class="btn btn-sm btn-secondary"
                            >
                                Edit
                            </a>

                            <form
                                action="<?= url('/modules/delete') ?>"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to delete this module?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $module['id'] ?>"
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