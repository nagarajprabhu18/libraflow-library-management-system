<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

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

    if (in_array('', $form, true) || strlen($password) < 6) {
        set_flash('error', 'Please complete all fields and use a password with at least 6 characters.');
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

            set_flash('success', 'Student created successfully.');
            redirect('admin/manage_students.php');
        } catch (PDOException $exception) {
            set_flash('error', 'Unable to create student. Registration number or email may already exist.');
        }
    }
}

$pageTitle = 'Add Student';
$pageHeading = 'Add Student';
$pageDescription = 'Create a student account from the admin panel.';
$currentRole = 'admin';
$activePage = 'add_student';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="surface-card">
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
                <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                    <button type="submit" class="btn btn-brand">Save Student</button>
                    <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/manage_students.php')) ?>">Back to Manage Students</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

