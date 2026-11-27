<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();

if (is_post_request() && isset($_POST['issued_id'])) {
    $issuedId = (int) $_POST['issued_id'];

    try {
        $pdo->beginTransaction();

        // Lock the issue record before changing status and restoring stock.
        $issueStatement = $pdo->prepare('SELECT * FROM issued_books WHERE id = :id FOR UPDATE');
        $issueStatement->execute(['id' => $issuedId]);
        $issue = $issueStatement->fetch();

        if (!$issue || $issue['status'] !== 'issued') {
            throw new RuntimeException('Selected issue record is not active.');
        }

        $returnStatement = $pdo->prepare(
            'UPDATE issued_books
             SET status = "returned", returned_at = CURDATE()
             WHERE id = :id'
        );
        $returnStatement->execute(['id' => $issuedId]);

        // Returning a book immediately adds one copy back to the available inventory.
        $stockStatement = $pdo->prepare('UPDATE books SET available_quantity = available_quantity + 1 WHERE id = :book_id');
        $stockStatement->execute(['book_id' => $issue['book_id']]);

        $pdo->commit();
        set_flash('success', 'Book marked as returned successfully.');
    } catch (Throwable $throwable) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        set_flash('error', $throwable->getMessage());
    }

    redirect('admin/return_book.php');
}

$activeIssues = $pdo->query(
    'SELECT
        ib.*,
        b.title,
        s.name AS student_name,
        l.name AS lecturer_name
     FROM issued_books ib
     INNER JOIN books b ON b.id = ib.book_id
     LEFT JOIN students s ON ib.user_type = "student" AND s.reg_no = ib.user_id
     LEFT JOIN lecturers l ON ib.user_type = "lecturer" AND l.lecturer_id = ib.user_id
     WHERE ib.status = "issued"
     ORDER BY ib.return_date ASC, ib.id ASC'
)->fetchAll();

$recentReturns = $pdo->query(
    'SELECT
        ib.*,
        b.title,
        s.name AS student_name,
        l.name AS lecturer_name
     FROM issued_books ib
     INNER JOIN books b ON b.id = ib.book_id
     LEFT JOIN students s ON ib.user_type = "student" AND s.reg_no = ib.user_id
     LEFT JOIN lecturers l ON ib.user_type = "lecturer" AND l.lecturer_id = ib.user_id
     WHERE ib.status = "returned"
     ORDER BY ib.returned_at DESC, ib.id DESC
     LIMIT 8'
)->fetchAll();

$pageTitle = 'Return Books';
$pageHeading = 'Return Books';
$pageDescription = 'Mark issued books as returned and restore their available quantity.';
$currentRole = 'admin';
$activePage = 'return_book';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-4">
    <div class="col-12 col-xxl-8">
        <div class="table-card">
            <h4 class="mb-1">Active Issued Books</h4>
            <p class="text-muted mb-3">Return items here to update the borrowing record and available stock.</p>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Book</th>
                        <th>Borrower</th>
                        <th>Issue Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$activeIssues): ?>
                        <tr>
                            <td colspan="6" class="empty-state">No active issued books at the moment.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($activeIssues as $issue): ?>
                            <?php $borrowerName = $issue['user_type'] === 'student' ? $issue['student_name'] : $issue['lecturer_name']; ?>
                            <tr>
                                <td class="fw-semibold"><?= e($issue['title']) ?></td>
                                <td><?= e(($borrowerName ?: $issue['user_id']) . ' (' . ucfirst($issue['user_type']) . ')') ?></td>
                                <td><?= e(format_date($issue['issue_date'])) ?></td>
                                <td><?= e(format_date($issue['return_date'])) ?></td>
                                <td>
                                    <span class="status-chip <?= e(due_badge_class($issue['return_date'], $issue['status'])) ?>">
                                        <?= e(issue_status_label($issue['return_date'], $issue['status'])) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form method="post" onsubmit="return confirm('Mark this book as returned?');">
                                        <input type="hidden" name="issued_id" value="<?= e((string) $issue['id']) ?>">
                                        <button type="submit" class="btn btn-sm btn-brand">Mark Returned</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-xxl-4">
        <div class="table-card">
            <h4 class="mb-1">Recent Returns</h4>
            <p class="text-muted mb-3">Latest completed return records.</p>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Book</th>
                        <th>Borrower</th>
                        <th>Returned</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$recentReturns): ?>
                        <tr>
                            <td colspan="3" class="empty-state">No returned books yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentReturns as $issue): ?>
                            <?php $borrowerName = $issue['user_type'] === 'student' ? $issue['student_name'] : $issue['lecturer_name']; ?>
                            <tr>
                                <td><?= e($issue['title']) ?></td>
                                <td><?= e($borrowerName ?: $issue['user_id']) ?></td>
                                <td><?= e(format_date($issue['returned_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
