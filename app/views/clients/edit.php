<?php
/**
 * MAR Solutions
 * Edit Client
 */

$title = 'Edit Client';

ob_start();
?>

<div class="page-header">

    <div>
        <h1>Edit Client</h1>
        <p>Update the client details.</p>
    </div>

    <div>
        <a
            href="<?= url('/clients') ?>"
            class="btn"
        >
            Back to Clients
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
        action="<?= url('/clients/update') ?>"
        class="form"
    >

        <input
            type="hidden"
            name="id"
            value="<?= (int) $client['id'] ?>"
        >


        <div class="form-grid">

            <div class="form-group">

                <label for="client_name">
                    Client Name <span>*</span>
                </label>

                <input
                    type="text"
                    id="client_name"
                    name="client_name"
                    value="<?= htmlspecialchars(
                        $client['client_name'] ?? ''
                    ) ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="contact_person">
                    Contact Person
                </label>

                <input
                    type="text"
                    id="contact_person"
                    name="contact_person"
                    value="<?= htmlspecialchars(
                        $client['contact_person'] ?? ''
                    ) ?>"
                >

            </div>


            <div class="form-group">

                <label for="phone">
                    Phone
                </label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="<?= htmlspecialchars(
                        $client['phone'] ?? ''
                    ) ?>"
                >

            </div>


            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars(
                        $client['email'] ?? ''
                    ) ?>"
                >

            </div>


            <div class="form-group form-group-full">

                <label for="address">
                    Address
                </label>

                <textarea
                    id="address"
                    name="address"
                    rows="4"
                ><?= htmlspecialchars(
                    $client['address'] ?? ''
                ) ?></textarea>

            </div>

        </div>


        <div class="form-actions">

            <a
                href="<?= url('/clients') ?>"
                class="btn"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Update Client
            </button>

        </div>

    </form>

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