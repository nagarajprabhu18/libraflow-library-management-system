<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

redirect_authenticated_user('admin');

$email = '';

if (is_post_request()) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        set_flash('error', 'Please enter both email and password.');
    } else {
        $statement = db()->prepare('SELECT * FROM admins WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        $admin = $statement->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            login_user('admin', $admin);
            set_flash('success', 'Welcome back, ' . $admin['name'] . '.');
            redirect('admin/dashboard.php');
        }

        set_flash('error', 'Invalid admin credentials.');
    }
}

$pageTitle = 'Admin Login';
$pageHeading = 'Admin Sign In';
$pageDescription = 'Access the protected administration dashboard.';
$isAuthPage = true;

require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-card w-100">
        <span class="badge text-bg-light border mb-3 px-3 py-2">Admin Access</span>
        <h2 class="mb-2">Manage your library from one secure dashboard</h2>
        <p class="text-muted mb-4">Use the seeded admin account from the SQL file or your own administrator credentials.</p>

        <form method="post" class="row g-3">
            <div class="col-12">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= e($email) ?>" placeholder="admin@library.com" required>
            </div>
            <div class="col-12">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <div class="col-12 d-grid">
                <button type="submit" class="btn btn-brand btn-lg">Login as Admin</button>
            </div>
        </form>

        <div class="mt-4 text-muted small">
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
