<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('lecturer');

$pdo = db();
$lecturerId = current_user_identifier();
$loans = fetch_member_loans($pdo, 'lecturer', $lecturerId);

$overdueCount = 0;
$dueSoonCount = 0;

foreach ($loans as $loan) {
    if (is_overdue($loan['return_date'], $loan['status'])) {
        $overdueCount++;
    } elseif (is_due_soon($loan['return_date'], $loan['status'])) {
        $dueSoonCount++;
    }
}

$pageTitle = 'Borrowed Books';
$pageHeading = 'Borrowed Books';
$pageDescription = 'Review all of your current and past borrowing records, including due dates and statuses.';
$currentRole = 'lecturer';
$activePage = 'borrowed_books';

require_once __DIR__ . '/../includes/header.php';
?>
<?php if ($overdueCount > 0): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        You currently have <?= e((string) $overdueCount) ?> overdue book(s).
    </div>
<?php endif; ?>

<?php if ($dueSoonCount > 0): ?>
    <div class="alert alert-warning">
        <i class="bi bi-alarm-fill me-2"></i>
        <?= e((string) $dueSoonCount) ?> book(s) are due soon. Please plan your return.
    </div>
<?php endif; ?>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Book</th>
                <th>Author</th>
                <th>Category</th>
                <th>Issue Date</th>
                <th>Return Date</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$loans): ?>
                <tr>
                    <td colspan="6" class="empty-state">You have not borrowed any books yet.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($loans as $loan): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($loan['title']) ?></td>
                        <td><?= e($loan['author']) ?></td>
                        <td><?= e($loan['category']) ?></td>
                        <td><?= e(format_date($loan['issue_date'])) ?></td>
                        <td><?= e(format_date($loan['return_date'])) ?></td>
                        <td>
                            <span class="status-chip <?= e(due_badge_class($loan['return_date'], $loan['status'])) ?>">
                                <?= e(issue_status_label($loan['return_date'], $loan['status'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

