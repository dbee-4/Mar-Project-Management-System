<?php
$pageTitle = 'Project People';
?>

<div class="page-header">

    <div>
        <h1>Project People</h1>
        <p>Manage members assigned to projects.</p>
    </div>

    <div>
        <a
            href="<?= url('/project-people/assign') ?>"
            class="btn btn-primary"
        >
            Assign Member
        </a>
    </div>

</div>

<?php if (empty($people)): ?>

    <div class="empty-state">
        <h3>No project members found</h3>
        <p>No members have been assigned to projects yet.</p>
    </div>

<?php else: ?>

    <div class="table-container">

        <table class="data-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Project</th>
                    <th>Member</th>
                    <th>Role</th>
                    <th>Assigned Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($people as $index => $person): ?>

                    <tr>

                        <td>
                            <?= $index + 1 ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $person['project_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $person['user_name'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $person['role'] ?? '-'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $person['assigned_date'] ?? '-'
                            ) ?>
                        </td>

                        <td>

                            <form
                                action="<?= url('/project-people/delete') ?>"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to remove this member from the project?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $person['id'] ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-sm btn-danger"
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