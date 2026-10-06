<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= htmlspecialchars($pageTitle ?? APP_NAME) ?>
    </title>

    <link
        rel="stylesheet"
        href="<?= asset('css/style.css') ?>"
    >

    <link
        rel="stylesheet"
        href="<?= asset('css/dashboard.css') ?>"
    >

    <link
        rel="stylesheet"
        href="<?= asset('css/forms.css') ?>"
    >
</head>

<body>

<div class="app-layout">