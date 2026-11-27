<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();

$metrics = $pdo->query(
    'SELECT
        (SELECT COUNT(*) FROM books) AS total_books,
        (SELECT COUNT(*) FROM students) AS total_students,
        (SELECT COUNT(*) FROM lecturers) AS total_lecturers,
        (SELECT COUNT(*) FROM issued_books WHERE status = "issued") AS issued_books,
        (SELECT COUNT(*) FROM issued_books WHERE status = "returned") AS returned_books,
        (SELECT COALESCE(SUM(available_quantity), 0) FROM books) AS available_books'
)->fetch();

$recentIssues = $pdo->query(
    'SELECT
        ib.*,
        b.title,
        s.name AS student_name,
        l.name AS lecturer_name
     FROM issued_books ib
     INNER JOIN books b ON b.id = ib.book_id
     LEFT JOIN students s ON ib.user_type = "student" AND s.reg_no = ib.user_id
     LEFT JOIN lecturers l ON ib.user_type = "lecturer" AND l.lecturer_id = ib.user_id
     ORDER BY ib.id DESC
     LIMIT 8'
)->fetchAll();

$cards = [
    ['label' => 'Total Books', 'value' => (int) $metrics['total_books'], 'icon' => 'book', 'note' => 'Titles in your library'],
    ['label' => 'Total Students', 'value' => (int) $metrics['total_students'], 'icon' => 'mortarboard', 'note' => 'Registered student members'],
    ['label' => 'Total Lecturers', 'value' => (int) $metrics['total_lecturers'], 'icon' => 'person-workspace', 'note' => 'Registered lecturer members'],
    ['label' => 'Issued Books', 'value' => (int) $metrics['issued_books'], 'icon' => 'send-check', 'note' => 'Currently on loan'],
    ['label' => 'Returned Books', 'value' => (int) $metrics['returned_books'], 'icon' => 'arrow-repeat', 'note' => 'Completed return records'],
    ['label' => 'Available Books', 'value' => (int) $metrics['available_books'], 'icon' => 'bookshelf', 'note' => 'Copies ready to borrow'],
];

$pageTitle = 'Admin Dashboard';
$pageHeading = 'Admin Dashboard';
$pageDescription = 'Monitor inventory, users, and borrowing activity from one place.';
$currentRole = 'admin';
$activePage = 'dashboard';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-4 mb-4">
    <?php foreach ($cards as $card): ?>
        <div class="col-sm-6 col-xl-4">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="stats-card__label"><?= e($card['label']) ?></div>
                        <div class="stats-card__value"><?= e((string) $card['value']) ?></div>
                        <div class="small text-muted"><?= e($card['note']) ?></div>
                    </div>
                    <span class="stats-card__icon"><i class="bi bi-<?= e($card['icon']) ?>"></i></span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-12 col-xxl-8">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="mb-1">Recent Issue Activity</h4>
                    <p class="text-muted mb-0">Latest lending and return records across students and lecturers.</p>
                </div>
                <a class="btn btn-brand btn-sm" href="<?= e(app_url('admin/reports.php')) ?>">View Full Reports</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Book</th>
                        <th>Borrower</th>
                        <th>Issue Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$recentIssues): ?>
                        <tr>
                            <td colspan="5" class="empty-state">No issue activity yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentIssues as $issue): ?>
                            <?php $borrowerName = $issue['user_type'] === 'student' ? $issue['student_name'] : $issue['lecturer_name']; ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= e($issue['title']) ?></div>
                                    <div class="small text-muted"><?= e(ucfirst($issue['user_type'])) ?></div>
                                </td>
                                <td><?= e($borrowerName ?: $issue['user_id']) ?></td>
                                <td><?= e(format_date($issue['issue_date'])) ?></td>
                                <td><?= e(format_date($issue['return_date'])) ?></td>
                                <td>
                                    <span class="status-chip <?= e(due_badge_class($issue['return_date'], $issue['status'])) ?>">
                                        <?= e(issue_status_label($issue['return_date'], $issue['status'])) ?>
                                    </span>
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
        <div class="surface-card h-100">
            <h4 class="mb-3">Quick Actions</h4>
            <div class="d-grid gap-2">
                <a class="btn btn-brand" href="<?= e(app_url('admin/add_book.php')) ?>"><i class="bi bi-journal-plus me-2"></i>Add New Book</a>
                <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/issue_book.php')) ?>"><i class="bi bi-send-plus me-2"></i>Issue Book</a>
                <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/return_book.php')) ?>"><i class="bi bi-arrow-counterclockwise me-2"></i>Manage Returns</a>
                <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/manage_students.php')) ?>"><i class="bi bi-people me-2"></i>View Students</a>
                <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/manage_lecturers.php')) ?>"><i class="bi bi-person-badge me-2"></i>View Lecturers</a>
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Inventory Health</h5>
            <div class="summary-strip">
                <div class="summary-pill">
                    <div class="fw-bold"><?= e((string) $metrics['issued_books']) ?> active loans</div>
                    <div class="small text-muted">Books currently issued out</div>
                </div>
                <div class="summary-pill">
                    <div class="fw-bold"><?= e((string) $metrics['available_books']) ?> copies free</div>
                    <div class="small text-muted">Available for new borrowing</div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

