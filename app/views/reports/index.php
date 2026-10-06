<?php
$pageTitle = 'Reports';
?>

<div class="page-header">

    <div>
        <h1>Reports</h1>
        <p>View project and team member reports.</p>
    </div>

</div>

<div class="section-card">

    <div class="section-header">
        <h2>Project Reports</h2>
    </div>

    <?php if (empty($projects)): ?>

        <div class="empty-state">
            <p>No projects are available for reporting.</p>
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
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Action</th>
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
                                    $project['status'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= (int) (
                                    $project['progress_percentage'] ?? 0
                                ) ?>%
                            </td>

                            <td>

                                <a
                                    href="<?= url('/reports/project?id=' . (int) $project['id']) ?>"
                                    class="btn btn-sm btn-primary"
                                >
                                    View Report
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<div class="section-card">

    <div class="section-header">
        <h2>Member Reports</h2>
    </div>

    <?php if (empty($members)): ?>

        <div class="empty-state">
            <p>No members are available for reporting.</p>
        </div>

    <?php else: ?>

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($members as $index => $member): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $member['name'] ?? '-'
                                ) ?>
                            </td>

                            <td>

                                <a
                                    href="<?= url('/reports/member?id=' . (int) $member['id']) ?>"
                                    class="btn btn-sm btn-primary"
                                >
                                    View Report
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>