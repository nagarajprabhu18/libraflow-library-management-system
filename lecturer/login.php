<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

redirect_authenticated_user('lecturer');

$pdo = db();
$identity = '';

if (is_post_request()) {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($identity === '' || $password === '') {
        set_flash('error', 'Please enter your lecturer ID or email and password.');
    } else {
        $statement = $pdo->prepare(
            'SELECT * FROM lecturers WHERE lecturer_id = :lecturer_id OR email = :email LIMIT 1'
        );
        $statement->execute([
            'lecturer_id' => $identity,
            'email' => $identity,
        ]);
        $lecturer = $statement->fetch();

        if ($lecturer && password_verify($password, $lecturer['password'])) {
            login_user('lecturer', $lecturer);
            set_flash('success', 'Welcome back, ' . $lecturer['name'] . '.');
            redirect('lecturer/dashboard.php');
        }

        set_flash('error', 'Invalid lecturer credentials.');
    }
}

$pageTitle = 'Lecturer Login';
$pageHeading = 'Lecturer Login';
$pageDescription = 'Sign in to view your borrowed books, alerts, and library catalog.';
$isAuthPage = true;

require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-card w-100">
        <span class="badge text-bg-light border mb-3 px-3 py-2">Lecturer Access</span>
        <h2 class="mb-2">Welcome back</h2>
        <p class="text-muted mb-4">Use your lecturer ID or email to access the lecturer dashboard.</p>

        <form method="post" class="row g-3">
            <div class="col-12">
                <label class="form-label">Lecturer ID or Email</label>
                <input type="text" name="identity" class="form-control" value="<?= e($identity) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-12 d-grid">
                <button type="submit" class="btn btn-brand btn-lg">Login as Lecturer</button>
            </div>
        </form>

        <p class="mt-4 mb-0 text-muted">Need an account? <a href="<?= e(app_url('lecturer/register.php')) ?>">Register here</a>.</p>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
