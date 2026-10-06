<?php
/**
 * MAR Solutions
 * Project Documents - List
 */

$title = 'Documents';

ob_start();
?>

<div class="page-header">

    <div>
        <h1>Documents</h1>
        <p>View documents uploaded for projects.</p>
    </div>

    <div>
        <a
            href="<?= url('/documents/upload') ?>"
            class="btn btn-primary"
        >
            Upload Document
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

    <?php if (empty($documents)): ?>

        <div class="empty-state">

            <p>No documents found.</p>

            <a
                href="<?= url('/documents/upload') ?>"
                class="btn btn-primary"
            >
                Upload First Document
            </a>

        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="data-table">

                <thead>

                    <tr>
                        <th>Document Name</th>
                        <th>Project</th>
                        <th>File Type</th>
                        <th>File Size</th>
                        <th>Uploaded By</th>
                        <th>Uploaded At</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($documents as $document): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $document['document_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $document['project_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $document['file_type'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $document['file_size_formatted']
                                    ?? ($document['file_size'] ?? '-')
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $document['uploaded_by_name'] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $document['created_at'] ?? '-'
                                ) ?>
                            </td>

                            <td>

                                <?php if (!empty($document['file_path'])): ?>

                                    <a
                                        href="<?= asset(
                                            $document['file_path']
                                        ) ?>"
                                        target="_blank"
                                        class="btn btn-sm"
                                    >
                                        Open
                                    </a>

                                <?php endif; ?>


                                <a
                                    href="<?= url(
                                        '/documents/delete?id=' .
                                        (int) $document['id']
                                    ) ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this document?');"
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