<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? 'Library Management System';
$pageHeading = $pageHeading ?? $pageTitle;
$pageDescription = $pageDescription ?? '';
$currentRole = $currentRole ?? current_role();
$activePage = $activePage ?? '';
$isAuthPage = $isAuthPage ?? false;
$showSidebar = !$isAuthPage && $currentRole !== null && is_logged_in($currentRole);
$roleLabel = $currentRole ? ucfirst($currentRole) : 'Visitor';
$sidebarItems = $showSidebar ? sidebar_links($currentRole) : [];
$currentPath = $_SERVER['PHP_SELF'] ?? '';
$firstLetter = strtoupper(substr(current_user_name(), 0, 1));
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(app_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="<?= $showSidebar ? 'app-body' : 'public-body' ?>">
<?php if ($showSidebar): ?>
    <div class="app-shell">
        <aside class="sidebar d-none d-lg-flex flex-column">
            <a class="sidebar-brand" href="<?= e(app_url(dashboard_path_for_role($currentRole))) ?>">
                <span class="sidebar-brand__icon"><i class="bi bi-book-half"></i></span>
                <span>
                    <strong>LibraFlow</strong>
                    <small>Library System</small>
                </span>
            </a>
            <div class="sidebar-section-label"><?= e($roleLabel) ?> Panel</div>
            <nav class="nav flex-column sidebar-nav">
                <?php foreach ($sidebarItems as $item): ?>
                    <a class="sidebar-link <?= $activePage === $item['key'] ? 'active' : '' ?>" href="<?= e(app_url($item['path'])) ?>">
                        <i class="bi bi-<?= e($item['icon']) ?>"></i>
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-footer mt-auto">
                <div class="small text-uppercase text-muted">Signed in as</div>
                <div class="fw-semibold"><?= e(current_user_name()) ?></div>
            </div>
        </aside>

        <div class="main-column">
            <nav class="navbar topbar">
                <div class="container-fluid px-0">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-outline-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                            <i class="bi bi-list"></i>
                        </button>
                        <div>
                            <div class="topbar-subtitle"><?= e($roleLabel) ?> Workspace</div>
                            <h1 class="topbar-title mb-0"><?= e($pageHeading) ?></h1>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="user-chip">
                            <span class="user-chip__avatar"><?= e($firstLetter) ?></span>
                            <div class="d-none d-sm-block">
                                <div class="small text-muted text-uppercase"><?= e($roleLabel) ?></div>
                                <div class="fw-semibold"><?= e(current_user_name()) ?></div>
                            </div>
                        </div>
                        <a class="btn btn-outline-secondary btn-sm" href="<?= e(app_url($currentRole . '/logout.php')) ?>">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </div>
                </div>
            </nav>

            <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
                <div class="offcanvas-header border-bottom border-secondary-subtle">
                    <h5 class="offcanvas-title" id="mobileSidebarLabel">LibraFlow</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <nav class="nav flex-column sidebar-nav">
                        <?php foreach ($sidebarItems as $item): ?>
                            <a class="sidebar-link <?= $activePage === $item['key'] ? 'active' : '' ?>" href="<?= e(app_url($item['path'])) ?>">
                                <i class="bi bi-<?= e($item['icon']) ?>"></i>
                                <span><?= e($item['label']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>

            <main class="page-content container-fluid">
                <?php if ($pageDescription !== ''): ?>
                    <p class="page-description"><?= e($pageDescription) ?></p>
                <?php endif; ?>
                <?php render_flash_messages(); ?>
<?php else: ?>
    <nav class="navbar navbar-expand-lg public-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= e(app_url('index.php')) ?>">
                <i class="bi bi-book-half me-2"></i>LibraFlow
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentPath, '/admin/') ? 'active' : '' ?>" href="<?= e(app_url('admin/login.php')) ?>">Admin</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentPath, '/student/') ? 'active' : '' ?>" href="<?= e(app_url('student/login.php')) ?>">Student</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_contains($currentPath, '/lecturer/') ? 'active' : '' ?>" href="<?= e(app_url('lecturer/login.php')) ?>">Lecturer</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-brand btn-sm" href="<?= e(app_url('student/register.php')) ?>">Get Started</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="public-main">
        <div class="container py-4">
            <?php render_flash_messages(); ?>
<?php endif; ?>

