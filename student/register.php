<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

redirect_authenticated_user('student');

$pdo = db();

$form = [
    'reg_no' => '',
    'name' => '',
    'email' => '',
    'phone' => '',
];

if (is_post_request()) {
    foreach ($form as $key => $value) {
        $form[$key] = trim($_POST[$key] ?? '');
    }
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (in_array('', $form, true) || strlen($password) < 6) {
        set_flash('error', 'Please complete all fields and choose a password with at least 6 characters.');
    } elseif ($password !== $confirmPassword) {
        set_flash('error', 'Password confirmation does not match.');
    } else {
        try {
            $statement = $pdo->prepare(
                'INSERT INTO students (reg_no, name, email, phone, password)
                 VALUES (:reg_no, :name, :email, :phone, :password)'
            );
            $statement->execute([
                'reg_no' => $form['reg_no'],
                'name' => $form['name'],
                'email' => $form['email'],
                'phone' => $form['phone'],
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            login_user('student', [
                'reg_no' => $form['reg_no'],
                'name' => $form['name'],
                'email' => $form['email'],
            ]);

            set_flash('success', 'Registration successful. Welcome to the student portal.');
            redirect('student/dashboard.php');
        } catch (PDOException $exception) {
            set_flash('error', 'Unable to register. Registration number or email may already exist.');
        }
    }
}

$pageTitle = 'Student Registration';
$pageHeading = 'Student Registration';
$pageDescription = 'Create a student account to track borrowed books and due dates.';
$isAuthPage = true;

require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-card w-100">
        <span class="badge text-bg-light border mb-3 px-3 py-2">Student Portal</span>
        <h2 class="mb-2">Create your student account</h2>
        <p class="text-muted mb-4">Register once to view issued books, due alerts, and the library catalog.</p>

        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Registration Number</label>
                <input type="text" name="reg_no" class="form-control" value="<?= e($form['reg_no']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= e($form['name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($form['email']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= e($form['phone']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <div class="col-12 d-grid">
                <button type="submit" class="btn btn-brand btn-lg">Create Student Account</button>
            </div>
        </form>

        <p class="mt-4 mb-0 text-muted">Already registered? <a href="<?= e(app_url('student/login.php')) ?>">Login here</a>.</p>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
