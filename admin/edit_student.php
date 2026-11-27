<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();
$regNo = trim($_GET['reg_no'] ?? '');

$statement = $pdo->prepare('SELECT * FROM students WHERE reg_no = :reg_no LIMIT 1');
$statement->execute(['reg_no' => $regNo]);
$student = $statement->fetch();

if (!$student) {
    set_flash('error', 'Student not found.');
    redirect('admin/manage_students.php');
}

$form = [
    'name' => $student['name'],
    'email' => $student['email'],
    'phone' => $student['phone'],
];

if (is_post_request()) {
    foreach ($form as $key => $value) {
        $form[$key] = trim($_POST[$key] ?? '');
    }
    $password = $_POST['password'] ?? '';

    if (in_array('', $form, true)) {
        set_flash('error', 'Please complete all required fields.');
    } else {
        try {
            if ($password !== '') {
                $updateStatement = $pdo->prepare(
                    'UPDATE students
                     SET name = :name, email = :email, phone = :phone, password = :password
                     WHERE reg_no = :reg_no'
                );
                $updateStatement->execute([
                    'name' => $form['name'],
                    'email' => $form['email'],
                    'phone' => $form['phone'],
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'reg_no' => $regNo,
                ]);
            } else {
                $updateStatement = $pdo->prepare(
                    'UPDATE students
                     SET name = :name, email = :email, phone = :phone
                     WHERE reg_no = :reg_no'
                );
                $updateStatement->execute([
                    'name' => $form['name'],
                    'email' => $form['email'],
                    'phone' => $form['phone'],
                    'reg_no' => $regNo,
                ]);
            }

            set_flash('success', 'Student updated successfully.');
            redirect('admin/manage_students.php');
        } catch (PDOException $exception) {
            set_flash('error', 'Unable to update student. Email may already exist.');
        }
    }
}

$pageTitle = 'Edit Student';
$pageHeading = 'Edit Student';
$pageDescription = 'Update the selected student profile and optionally reset the password.';
$currentRole = 'admin';
$activePage = 'manage_students';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="surface-card">
            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Registration Number</label>
                    <input type="text" class="form-control" value="<?= e($student['reg_no']) ?>" disabled>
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
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                </div>
                <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                    <button type="submit" class="btn btn-brand">Update Student</button>
                    <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/manage_students.php')) ?>">Back to Manage Students</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

