<?php
$pageTitle = 'Module Assignments';
?>

<div class="page-header">

    <div>
        <h1>Module Assignments</h1>
        <p>Manage members assigned to project modules.</p>
    </div>

</div>

<?php if (empty($assignments)): ?>

    <div class="empty-state">
        <h3>No module assignments found</h3>
        <p>No members have been assigned to modules yet.</p>
    </div>

<?php else: ?>

    <div class="table-container">

        <table class="data-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Project</th>
                    <th>Module</th>
                    <th>Member</th>
                    <th>Assigned Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($assignments as $index => $assignment): ?>

                    <tr>

                        <td>
                            <?= $index + 1 ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $assignment['project_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $assignment['module_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $assignment['user_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $assignment['assigned_date'] ?? '-'
                            ) ?>
                        </td>

                        <td>

                            <form
                                action="<?= url('/module-assignments/delete') ?>"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to remove this assignment?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $assignment['id'] ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-danger"
                                >
                                    Remove
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

<?php endif; ?>