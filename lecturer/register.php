<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

redirect_authenticated_user('lecturer');

$pdo = db();

$form = [
    'lecturer_id' => '',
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
                'INSERT INTO lecturers (lecturer_id, name, email, phone, password)
                 VALUES (:lecturer_id, :name, :email, :phone, :password)'
            );
            $statement->execute([
                'lecturer_id' => $form['lecturer_id'],
                'name' => $form['name'],
                'email' => $form['email'],
                'phone' => $form['phone'],
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            login_user('lecturer', [
                'lecturer_id' => $form['lecturer_id'],
                'name' => $form['name'],
                'email' => $form['email'],
            ]);

            set_flash('success', 'Registration successful. Welcome to the lecturer portal.');
            redirect('lecturer/dashboard.php');
        } catch (PDOException $exception) {
            set_flash('error', 'Unable to register. Lecturer ID or email may already exist.');
        }
    }
}

$pageTitle = 'Lecturer Registration';
$pageHeading = 'Lecturer Registration';
$pageDescription = 'Create a lecturer account to track issued books and due dates.';
$isAuthPage = true;

require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-card w-100">
        <span class="badge text-bg-light border mb-3 px-3 py-2">Lecturer Portal</span>
        <h2 class="mb-2">Create your lecturer account</h2>
        <p class="text-muted mb-4">Register once to see your borrowing records, due alerts, and available catalog.</p>

        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Lecturer ID</label>
                <input type="text" name="lecturer_id" class="form-control" value="<?= e($form['lecturer_id']) ?>" required>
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
                <button type="submit" class="btn btn-brand btn-lg">Create Lecturer Account</button>
            </div>
        </form>

        <p class="mt-4 mb-0 text-muted">Already registered? <a href="<?= e(app_url('lecturer/login.php')) ?>">Login here</a>.</p>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
