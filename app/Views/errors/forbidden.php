<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
403 - Forbidden
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container d-flex flex-column justify-content-center align-items-center text-center flex-grow-1 py-5">

    <h1 class="display-1 fw-bold text-danger">403</h1>

    <h3 class="mb-3">Access Forbidden</h3>

    <p class="text-muted mb-4">
        You don't have permission to access this page.
        Please contact your administrator if you believe this is a mistake.
    </p>

    <a href="<?= site_url('/') ?>" class="btn btn-primary">
        Back to Home
    </a>

</div>

<?= $this->endSection() ?>