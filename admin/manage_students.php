<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();

if (is_post_request() && isset($_POST['delete_reg_no'])) {
    $regNo = trim($_POST['delete_reg_no']);

    $issueStatement = $pdo->prepare('SELECT COUNT(*) FROM issued_books WHERE user_type = "student" AND user_id = :user_id AND status = "issued"');
    $issueStatement->execute(['user_id' => $regNo]);

    if ((int) $issueStatement->fetchColumn() > 0) {
        set_flash('error', 'This student has active issued books and cannot be deleted.');
    } else {
        $deleteStatement = $pdo->prepare('DELETE FROM students WHERE reg_no = :reg_no');
        $deleteStatement->execute(['reg_no' => $regNo]);
        set_flash('success', 'Student deleted successfully.');
    }

    redirect('admin/manage_students.php');
}

$students = $pdo->query('SELECT * FROM students ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'Manage Students';
$pageHeading = 'Manage Students';
$pageDescription = 'Review student accounts, update details, and remove records when needed.';
$currentRole = 'admin';
$activePage = 'manage_students';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="table-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h4 class="mb-1">Student Accounts</h4>
            <p class="text-muted mb-0">All registered student members in the system.</p>
        </div>
        <a class="btn btn-brand" href="<?= e(app_url('admin/add_student.php')) ?>"><i class="bi bi-person-plus me-1"></i>Add Student</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Reg No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Created</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$students): ?>
                <tr>
                    <td colspan="6" class="empty-state">No students found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($student['reg_no']) ?></td>
                        <td><?= e($student['name']) ?></td>
                        <td><?= e($student['email']) ?></td>
                        <td><?= e($student['phone']) ?></td>
                        <td><?= e(format_date($student['created_at'], 'd M Y, h:i A')) ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a class="btn btn-sm btn-outline-secondary" href="<?= e(app_url('admin/edit_student.php?reg_no=' . urlencode($student['reg_no']))) ?>">Edit</a>
                                <form method="post" onsubmit="return confirm('Delete this student account?');">
                                    <input type="hidden" name="delete_reg_no" value="<?= e($student['reg_no']) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

