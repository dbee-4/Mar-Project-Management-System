<?php
/**
 * MAR Solutions
 * View Client
 */

$title = 'Client Details';

ob_start();
?>

<div class="page-header">

    <div>
        <h1>Client Details</h1>
        <p>View client information and related projects.</p>
    </div>

    <div>

        <a
            href="<?= url('/clients/edit?id=' . (int) $client['id']) ?>"
            class="btn btn-primary"
        >
            Edit Client
        </a>

        <a
            href="<?= url('/clients') ?>"
            class="btn"
        >
            Back to Clients
        </a>

    </div>

</div>


<div class="card">

    <div class="details-grid">

        <div class="detail-item">

            <strong>Client Name</strong>

            <span>
                <?= htmlspecialchars($client['client_name']) ?>
            </span>

        </div>


        <div class="detail-item">

            <strong>Contact Person</strong>

            <span>
                <?= htmlspecialchars(
                    $client['contact_person'] ?? '-'
                ) ?>
            </span>

        </div>


        <div class="detail-item">

            <strong>Phone</strong>

            <span>
                <?= htmlspecialchars(
                    $client['phone'] ?? '-'
                ) ?>
            </span>

        </div>


        <div class="detail-item">

            <strong>Email</strong>

            <span>
                <?= htmlspecialchars(
                    $client['email'] ?? '-'
                ) ?>
            </span>

        </div>


        <div class="detail-item detail-item-full">

            <strong>Address</strong>

            <span>
                <?= nl2br(
                    htmlspecialchars(
                        $client['address'] ?? '-'
                    )
                ) ?>
            </span>

        </div>

    </div>

</div>


<div class="card">

    <div class="card-header">

        <h2>Projects</h2>

    </div>


    <?php if (empty($projects)): ?>

        <p>No projects are associated with this client.</p>

    <?php else: ?>

        <div class="table-responsive">

            <table class="data-table">

                <thead>

                    <tr>
                        <th>Project</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Start Date</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($projects as $project): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $project['project_name']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $project['project_code'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $project['status'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $project['start_date'] ?? '-'
                                ) ?>
                            </td>

                            <td>

                                <a
                                    href="<?= url(
                                        '/projects/view?id=' .
                                        (int) $project['id']
                                    ) ?>"
                                    class="btn btn-sm"
                                >
                                    View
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