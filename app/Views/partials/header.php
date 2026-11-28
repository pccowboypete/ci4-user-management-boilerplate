<header>
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container-fluid px-4">

            <!-- SNA Logo -->
            <a class="navbar-brand fw-bold fs-4" href="<?= site_url('/') ?>">
                UMS
            </a>

            <?php if (session()->has('user_id')): ?>

                <!-- Mobile Navigation Toggle -->
                <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">

                    <!-- Main Navigation -->
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3 me-lg-3">

                        <?php if (session()->get('role') === 'superadmin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= site_url('users') ?>">Users</a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <!-- Three-dot Menu -->
                    <div class="dropdown">
                        <button class="btn btn-light border-0"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Open account menu">
                            <span class="fs-4 lh-1">⋮</span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <a class="dropdown-item" href="<?= site_url('change-password') ?>">
                                Change Password
                            </a>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                                    Log Out
                                </a>
                            </li>

                        </ul>
                    </div>

                </div>

            <?php endif; ?>

        </div>
    </nav>
</header>