<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Login
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container d-flex justify-content-center align-items-center py-5">

    <div class="card border-0 shadow-sm w-100" style="max-width: 420px;">

        <div class="card-body p-4">

            <form action="<?= site_url('login') ?>" method="post">
                
            <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        value="<?= esc(old('username')) ?>"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Sign In
                </button>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>