<?php
/**
 * MAR Solutions
 * Upload Project Document
 */

$title = 'Upload Document';

ob_start();
?>

<div class="page-header">

    <div>
        <h1>Upload Document</h1>
        <p>Add a document to a project.</p>
    </div>

    <div>
        <a
            href="<?= url('/documents') ?>"
            class="btn"
        >
            Back to Documents
        </a>
    </div>

</div>


<?php if (!empty($_SESSION['flash']['error'])): ?>

    <div class="alert alert-error">
        <?= htmlspecialchars($_SESSION['flash']['error']) ?>
    </div>

    <?php unset($_SESSION['flash']['error']); ?>

<?php endif; ?>


<div class="card">

    <form
        method="POST"
        action="<?= url('/documents/store') ?>"
        enctype="multipart/form-data"
        class="form"
    >

        <div class="form-grid">

            <div class="form-group">

                <label for="project_id">
                    Project <span>*</span>
                </label>

                <select
                    id="project_id"
                    name="project_id"
                    required
                >

                    <option value="">
                        Select Project
                    </option>

                    <?php foreach ($projects ?? [] as $project): ?>

                        <option
                            value="<?= (int) $project['id'] ?>"
                            <?= (
                                (int) (
                                    $_SESSION['old']['project_id'] ?? 0
                                ) === (int) $project['id']
                            ) ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars(
                                $project['project_name']
                            ) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="form-group">

                <label for="document_name">
                    Document Name <span>*</span>
                </label>

                <input
                    type="text"
                    id="document_name"
                    name="document_name"
                    value="<?= htmlspecialchars(
                        $_SESSION['old']['document_name'] ?? ''
                    ) ?>"
                    placeholder="Enter document name"
                    required
                >

            </div>


            <div class="form-group form-group-full">

                <label for="document">
                    Select File <span>*</span>
                </label>

                <input
                    type="file"
                    id="document"
                    name="document"
                    required
                >

                <small>
                    Upload the required project document.
                </small>

            </div>


            <div class="form-group form-group-full">

                <label for="description">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Enter a short description of the document..."
                ><?= htmlspecialchars(
                    $_SESSION['old']['description'] ?? ''
                ) ?></textarea>

            </div>

        </div>


        <div class="form-actions">

            <a
                href="<?= url('/documents') ?>"
                class="btn"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Upload Document
            </button>

        </div>

    </form>

</div>

<?php

unset($_SESSION['old']);

$content = ob_get_clean();

require VIEW_PATH . '/layouts/header.php';
require VIEW_PATH . '/layouts/navbar.php';
require VIEW_PATH . '/layouts/sidebar.php';

echo '<main class="main-content">';
echo $content;
echo '</main>';

require VIEW_PATH . '/layouts/footer.php';

?>