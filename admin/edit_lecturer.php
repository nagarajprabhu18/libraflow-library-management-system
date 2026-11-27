<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();
$lecturerId = trim($_GET['lecturer_id'] ?? '');

$statement = $pdo->prepare('SELECT * FROM lecturers WHERE lecturer_id = :lecturer_id LIMIT 1');
$statement->execute(['lecturer_id' => $lecturerId]);
$lecturer = $statement->fetch();

if (!$lecturer) {
    set_flash('error', 'Lecturer not found.');
    redirect('admin/manage_lecturers.php');
}

$form = [
    'name' => $lecturer['name'],
    'email' => $lecturer['email'],
    'phone' => $lecturer['phone'],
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
                    'UPDATE lecturers
                     SET name = :name, email = :email, phone = :phone, password = :password
                     WHERE lecturer_id = :lecturer_id'
                );
                $updateStatement->execute([
                    'name' => $form['name'],
                    'email' => $form['email'],
                    'phone' => $form['phone'],
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'lecturer_id' => $lecturerId,
                ]);
            } else {
                $updateStatement = $pdo->prepare(
                    'UPDATE lecturers
                     SET name = :name, email = :email, phone = :phone
                     WHERE lecturer_id = :lecturer_id'
                );
                $updateStatement->execute([
                    'name' => $form['name'],
                    'email' => $form['email'],
                    'phone' => $form['phone'],
                    'lecturer_id' => $lecturerId,
                ]);
            }

            set_flash('success', 'Lecturer updated successfully.');
            redirect('admin/manage_lecturers.php');
        } catch (PDOException $exception) {
            set_flash('error', 'Unable to update lecturer. Email may already exist.');
        }
    }
}

$pageTitle = 'Edit Lecturer';
$pageHeading = 'Edit Lecturer';
$pageDescription = 'Update the selected lecturer profile and optionally reset the password.';
$currentRole = 'admin';
$activePage = 'manage_lecturers';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="surface-card">
            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lecturer ID</label>
                    <input type="text" class="form-control" value="<?= e($lecturer['lecturer_id']) ?>" disabled>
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
                    <button type="submit" class="btn btn-brand">Update Lecturer</button>
                    <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/manage_lecturers.php')) ?>">Back to Manage Lecturers</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

