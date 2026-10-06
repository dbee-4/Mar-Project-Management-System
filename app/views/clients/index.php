<?php
/**
 * MAR Solutions
 * Client List
 */

$title = 'Clients';

ob_start();
?>

<div class="page-header">

    <div>
        <h1>Clients</h1>
        <p>Manage all MAR Solutions clients.</p>
    </div>

    <div>
        <a
            href="<?= url('/clients/create') ?>"
            class="btn btn-primary"
        >
            Add Client
        </a>
    </div>

</div>


<?php if (!empty($_SESSION['flash']['success'])): ?>

    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['flash']['success']) ?>
    </div>

    <?php unset($_SESSION['flash']['success']); ?>

<?php endif; ?>


<?php if (!empty($_SESSION['flash']['error'])): ?>

    <div class="alert alert-error">
        <?= htmlspecialchars($_SESSION['flash']['error']) ?>
    </div>

    <?php unset($_SESSION['flash']['error']); ?>

<?php endif; ?>


<div class="card">

    <?php if (empty($clients)): ?>

        <div class="empty-state">
            <p>No clients found.</p>

            <a
                href="<?= url('/clients/create') ?>"
                class="btn btn-primary"
            >
                Add First Client
            </a>
        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="data-table">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Client Name</th>
                        <th>Contact Person</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Projects</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($clients as $client): ?>

                        <tr>

                            <td>
                                <?= (int) $client['id'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($client['client_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $client['contact_person'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $client['phone'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $client['email'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= (int) (
                                    $client['project_count'] ?? 0
                                ) ?>
                            </td>

                            <td>

                                <a
                                    href="<?= url(
                                        '/clients/view?id=' . (int) $client['id']
                                    ) ?>"
                                    class="btn btn-sm"
                                >
                                    View
                                </a>

                                <a
                                    href="<?= url(
                                        '/clients/edit?id=' . (int) $client['id']
                                    ) ?>"
                                    class="btn btn-sm"
                                >
                                    Edit
                                </a>

                                <a
                                    href="<?= url(
                                        '/clients/delete?id=' . (int) $client['id']
                                    ) ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this client?');"
                                >
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<?php
$content = ob_get_clean();

require VIEW_PATH . '/layouts/header.php';
require VIEW_PATH . '/layouts/navbar.php';
require VIEW_PATH . '/layouts/sidebar.php';

echo '<main class="main-content">';
echo $content;
echo '</main>';

require VIEW_PATH . '/layouts/footer.php';
?>