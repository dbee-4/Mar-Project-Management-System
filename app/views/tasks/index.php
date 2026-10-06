<?php
$pageTitle = 'Tasks';
?>

<div class="page-header">

    <div>
        <h1>Tasks</h1>
        <p>Manage tasks under project modules.</p>
    </div>

    <div>
        <a
            href="<?= url('/tasks/create') ?>"
            class="btn btn-primary"
        >
            Add Task
        </a>
    </div>

</div>

<?php if (empty($tasks)): ?>

    <div class="empty-state">
        <h3>No tasks found</h3>
        <p>There are no tasks available yet.</p>
    </div>

<?php else: ?>

    <div class="table-container">

        <table class="data-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Task</th>
                    <th>Project</th>
                    <th>Module</th>
                    <th>Assigned To</th>
                    <th>Expected Duration</th>
                    <th>Actual Duration</th>
                    <th>Status</th>
                    <th>Progress</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($tasks as $index => $task): ?>

                    <tr>

                        <td>
                            <?= $index + 1 ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $task['task_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $task['project_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $task['module_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $task['user_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $task['expected_duration'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $task['actual_duration'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $task['status'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= (int) (
                                $task['progress_percentage'] ?? 0
                            ) ?>%
                        </td>

                        <td class="action-buttons">

                            <a
                                href="<?= url('/tasks/view?id=' . (int) $task['id']) ?>"
                                class="btn btn-sm btn-info"
                            >
                                View
                            </a>

                            <a
                                href="<?= url('/tasks/edit?id=' . (int) $task['id']) ?>"
                                class="btn btn-sm btn-secondary"
                            >
                                Edit
                            </a>

                            <form
                                action="<?= url('/tasks/delete') ?>"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to delete this task?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $task['id'] ?>"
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