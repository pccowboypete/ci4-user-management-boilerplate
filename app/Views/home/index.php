<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Home
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('success')) ?>

        <button type="button" class="btn-close"
            data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="container-fluid d-flex justify-content-center align-items-center flex-grow-1">

    <div class="text-center">
        <h3 class="mb-2">
            Welcome, <?= esc(session()->get('username')) ?>!
        </h3>

        <p class="text-muted mb-0">
            Welcome to the User Management System.
        </p>
    </div>

</div>

<?= $this->endSection() ?>