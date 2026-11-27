<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();

$issuedBooks = $pdo->query(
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
     ORDER BY ib.return_date ASC, ib.id DESC'
)->fetchAll();

$returnedBooks = $pdo->query(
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
     ORDER BY ib.returned_at DESC, ib.id DESC'
)->fetchAll();

$overdueBooks = $pdo->query(
    'SELECT
        ib.*,
        b.title,
        s.name AS student_name,
        l.name AS lecturer_name
     FROM issued_books ib
     INNER JOIN books b ON b.id = ib.book_id
     LEFT JOIN students s ON ib.user_type = "student" AND s.reg_no = ib.user_id
     LEFT JOIN lecturers l ON ib.user_type = "lecturer" AND l.lecturer_id = ib.user_id
     WHERE ib.status = "issued" AND ib.return_date < CURDATE()
     ORDER BY ib.return_date ASC, ib.id DESC'
)->fetchAll();

$pageTitle = 'Reports';
$pageHeading = 'Reports';
$pageDescription = 'Review issued, returned, and overdue borrowing records.';
$currentRole = 'admin';
$activePage = 'reports';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-card__label">Issued Books</div>
                    <div class="stats-card__value"><?= e((string) count($issuedBooks)) ?></div>
                    <div class="small text-muted">Currently active records</div>
                </div>
                <span class="stats-card__icon"><i class="bi bi-send-check"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-card__label">Returned Books</div>
                    <div class="stats-card__value"><?= e((string) count($returnedBooks)) ?></div>
                    <div class="small text-muted">Completed borrowing cycles</div>
                </div>
                <span class="stats-card__icon"><i class="bi bi-arrow-repeat"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-card__label">Overdue Books</div>
                    <div class="stats-card__value"><?= e((string) count($overdueBooks)) ?></div>
                    <div class="small text-muted">Need immediate follow-up</div>
                </div>
                <span class="stats-card__icon"><i class="bi bi-exclamation-circle"></i></span>
            </div>
        </div>
    </div>
</div>

<?php
$sections = [
    ['title' => 'Issued Books', 'rows' => $issuedBooks],
    ['title' => 'Returned Books', 'rows' => $returnedBooks],
    ['title' => 'Overdue Books', 'rows' => $overdueBooks],
];
?>

<?php foreach ($sections as $section): ?>
    <div class="table-card mb-4">
        <h4 class="mb-3"><?= e($section['title']) ?></h4>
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
                <?php if (!$section['rows']): ?>
                    <tr>
                        <td colspan="5" class="empty-state">No records available in this section.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($section['rows'] as $row): ?>
                        <?php $borrowerName = $row['user_type'] === 'student' ? $row['student_name'] : $row['lecturer_name']; ?>
                        <tr>
                            <td class="fw-semibold"><?= e($row['title']) ?></td>
                            <td><?= e(($borrowerName ?: $row['user_id']) . ' (' . ucfirst($row['user_type']) . ')') ?></td>
                            <td><?= e(format_date($row['issue_date'])) ?></td>
                            <td><?= e(format_date($row['return_date'])) ?></td>
                            <td>
                                <span class="status-chip <?= e(due_badge_class($row['return_date'], $row['status'])) ?>">
                                    <?= e(issue_status_label($row['return_date'], $row['status'])) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endforeach; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

