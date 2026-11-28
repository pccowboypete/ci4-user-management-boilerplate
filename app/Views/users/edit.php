<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Edit User
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="mb-1">Edit User</h3>
        <p class="text-muted mb-0">Update user account details and access.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="post" action="<?= site_url('users/update/' . $user['id']) ?>">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        value="<?= esc($user['username']) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= esc($user['email']) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="superadmin" <?= $user['role'] === 'superadmin' ? 'selected' : '' ?>>Superadmin</option>
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="editor" <?= $user['role'] === 'editor' ? 'selected' : '' ?>>Editor</option>
                        <option value="viewer" <?= $user['role'] === 'viewer' ? 'selected' : '' ?>>Viewer</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="deactivated" <?= $user['status'] === 'deactivated' ? 'selected' : '' ?>>Deactivated</option>
                    </select>
                </div>

                <hr class="my-4">

                <h5 class="mb-3">Change Password</h5>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        autocomplete="new-password"
                        placeholder="Leave blank to keep current password">
                    <div class="form-text">
                        Leave this field blank if you don't want to change the password.
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    
                    <a href="<?= site_url('users') ?>" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Save Changes
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>