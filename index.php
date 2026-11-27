<?php

declare(strict_types=1);

$pageTitle = 'LibraFlow | Library Management System';
$pageHeading = 'Modern library operations for admins, students, and lecturers';
$pageDescription = 'Track books, manage borrowers, monitor returns, and keep every library member informed with a clean responsive interface.';
$isAuthPage = true;

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <div class="hero-card">
                <span class="badge text-bg-light border mb-3 px-3 py-2">Core PHP + MySQL + Bootstrap 5</span>
                <h1 class="hero-title">A complete full-stack library system with role-based access and real-time lending workflows.</h1>
                <p class="hero-lead">
                    Manage books, students, lecturers, issue records, returns, overdue alerts, and catalog browsing from one polished dashboard experience built for desktop and mobile.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-brand btn-lg" href="<?= e(app_url('admin/login.php')) ?>">Admin Login</a>
                    <a class="btn btn-outline-secondary btn-lg" href="<?= e(app_url('student/register.php')) ?>">Student Register</a>
                    <a class="btn btn-outline-secondary btn-lg" href="<?= e(app_url('lecturer/register.php')) ?>">Lecturer Register</a>
                </div>
                <div class="summary-strip mt-4">
                    <div class="summary-pill">
                        <div class="fw-bold">Issue & Return Tracking</div>
                        <div class="small text-muted">Maintain live available quantity and borrowing history.</div>
                    </div>
                    <div class="summary-pill">
                        <div class="fw-bold">Separate Role Dashboards</div>
                        <div class="small text-muted">Dedicated spaces for admin, student, and lecturer workflows.</div>
                    </div>
                    <div class="summary-pill">
                        <div class="fw-bold">Responsive UI</div>
                        <div class="small text-muted">Sidebar + navbar layout that adapts gracefully to mobile screens.</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="hero-card h-100">
                <h3 class="mb-3">Quick Access</h3>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="role-card surface-card">
                            <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
                            <h5>Admin Panel</h5>
                            <p class="text-muted mb-3">Control inventory, manage users, issue books, return books, and review reports.</p>
                            <a class="btn btn-sm btn-brand" href="<?= e(app_url('admin/login.php')) ?>">Open Admin Login</a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-12">
                        <div class="role-card surface-card">
                            <div class="feature-icon"><i class="bi bi-mortarboard"></i></div>
                            <h5>Student Portal</h5>
                            <p class="text-muted mb-3">Register, log in, see borrowed books, track due dates, and browse the catalog.</p>
                            <a class="btn btn-sm btn-outline-secondary" href="<?= e(app_url('student/login.php')) ?>">Student Login</a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-12">
                        <div class="role-card surface-card">
                            <div class="feature-icon"><i class="bi bi-person-workspace"></i></div>
                            <h5>Lecturer Portal</h5>
                            <p class="text-muted mb-3">Monitor active loans, get due alerts, and access the full library catalog.</p>
                            <a class="btn btn-sm btn-outline-secondary" href="<?= e(app_url('lecturer/login.php')) ?>">Lecturer Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-md-4">
            <div class="feature-card surface-card">
                <div class="feature-icon"><i class="bi bi-bookshelf"></i></div>
                <h5>Inventory Management</h5>
                <p class="text-muted mb-0">Add, edit, search, and remove books while keeping quantity balances accurate.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card surface-card">
                <div class="feature-icon"><i class="bi bi-arrow-repeat"></i></div>
                <h5>Issue & Return Workflow</h5>
                <p class="text-muted mb-0">Issue books to students or lecturers and automatically adjust available stock.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card surface-card">
                <div class="feature-icon"><i class="bi bi-bell"></i></div>
                <h5>Due & Overdue Alerts</h5>
                <p class="text-muted mb-0">Surface near-due and overdue warnings with Bootstrap alerts across user dashboards.</p>
            </div>
        </div>
    </div>

</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
