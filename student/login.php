<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

redirect_authenticated_user('student');

$pdo = db();
$identity = '';

if (is_post_request()) {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($identity === '' || $password === '') {
        set_flash('error', 'Please enter your registration number or email and password.');
    } else {
        $statement = $pdo->prepare(
            'SELECT * FROM students WHERE reg_no = :reg_no OR email = :email LIMIT 1'
        );
        $statement->execute([
            'reg_no' => $identity,
            'email' => $identity,
        ]);
        $student = $statement->fetch();

        if ($student && password_verify($password, $student['password'])) {
            login_user('student', $student);
            set_flash('success', 'Welcome back, ' . $student['name'] . '.');
            redirect('student/dashboard.php');
        }

        set_flash('error', 'Invalid student credentials.');
    }
}

$pageTitle = 'Student Login';
$pageHeading = 'Student Login';
$pageDescription = 'Sign in to view your borrowed books, alerts, and library catalog.';
$isAuthPage = true;

require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-card w-100">
        <span class="badge text-bg-light border mb-3 px-3 py-2">Student Access</span>
        <h2 class="mb-2">Welcome back</h2>
        <p class="text-muted mb-4">Use your registration number or email to access the student dashboard.</p>

        <form method="post" class="row g-3">
            <div class="col-12">
                <label class="form-label">Registration Number or Email</label>
                <input type="text" name="identity" class="form-control" value="<?= e($identity) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-12 d-grid">
                <button type="submit" class="btn btn-brand btn-lg">Login as Student</button>
            </div>
        </form>

        <p class="mt-4 mb-0 text-muted">Need an account? <a href="<?= e(app_url('student/register.php')) ?>">Register here</a>.</p>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
