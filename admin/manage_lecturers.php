<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();

if (is_post_request() && isset($_POST['delete_lecturer_id'])) {
    $lecturerId = trim($_POST['delete_lecturer_id']);

    $issueStatement = $pdo->prepare('SELECT COUNT(*) FROM issued_books WHERE user_type = "lecturer" AND user_id = :user_id AND status = "issued"');
    $issueStatement->execute(['user_id' => $lecturerId]);

    if ((int) $issueStatement->fetchColumn() > 0) {
        set_flash('error', 'This lecturer has active issued books and cannot be deleted.');
    } else {
        $deleteStatement = $pdo->prepare('DELETE FROM lecturers WHERE lecturer_id = :lecturer_id');
        $deleteStatement->execute(['lecturer_id' => $lecturerId]);
        set_flash('success', 'Lecturer deleted successfully.');
    }

    redirect('admin/manage_lecturers.php');
}

$lecturers = $pdo->query('SELECT * FROM lecturers ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'Manage Lecturers';
$pageHeading = 'Manage Lecturers';
$pageDescription = 'Review lecturer accounts, update profiles, and remove records when appropriate.';
$currentRole = 'admin';
$activePage = 'manage_lecturers';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="table-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h4 class="mb-1">Lecturer Accounts</h4>
            <p class="text-muted mb-0">All registered lecturer members in the system.</p>
        </div>
        <a class="btn btn-brand" href="<?= e(app_url('admin/add_lecturer.php')) ?>"><i class="bi bi-person-plus me-1"></i>Add Lecturer</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Lecturer ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Created</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$lecturers): ?>
                <tr>
                    <td colspan="6" class="empty-state">No lecturers found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($lecturers as $lecturer): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($lecturer['lecturer_id']) ?></td>
                        <td><?= e($lecturer['name']) ?></td>
                        <td><?= e($lecturer['email']) ?></td>
                        <td><?= e($lecturer['phone']) ?></td>
                        <td><?= e(format_date($lecturer['created_at'], 'd M Y, h:i A')) ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a class="btn btn-sm btn-outline-secondary" href="<?= e(app_url('admin/edit_lecturer.php?lecturer_id=' . urlencode($lecturer['lecturer_id']))) ?>">Edit</a>
                                <form method="post" onsubmit="return confirm('Delete this lecturer account?');">
                                    <input type="hidden" name="delete_lecturer_id" value="<?= e($lecturer['lecturer_id']) ?>">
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

