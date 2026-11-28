<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>UMS | <?= esc($this->renderSection('title') ?: 'Dashboard') ?></title>

    <!-- Bootstrap 5.3.8 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css?v=' . time()) ?>">
    <style>
        /* Sharp corners throughout the application */
        :root {
            --bs-border-radius: 0;
            --bs-border-radius-sm: 0;
            --bs-border-radius-lg: 0;
            --bs-border-radius-xl: 0;
            --bs-border-radius-xxl: 0;
            --bs-border-radius-pill: 0;
        }

        body {
            background-color: #f8f9fa;
        }
    </style>

    <?= $this->renderSection('styles') ?>
</head>

<body>

    <?= $this->include('partials/header') ?>

    <main class="container-fluid py-4 d-flex flex-column">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <?= $this->renderSection('scripts') ?>

</body>

</html>