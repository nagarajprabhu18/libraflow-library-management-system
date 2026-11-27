<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('lecturer');

$pdo = db();
$lecturerId = current_user_identifier();

$lecturerStatement = $pdo->prepare('SELECT * FROM lecturers WHERE lecturer_id = :lecturer_id LIMIT 1');
$lecturerStatement->execute(['lecturer_id' => $lecturerId]);
$lecturer = $lecturerStatement->fetch();

if (!$lecturer) {
    logout_all_roles();
    set_flash('error', 'Lecturer account could not be found.');
    redirect('lecturer/login.php');
}

$metrics = fetch_member_metrics($pdo, 'lecturer', $lecturerId);
$activeLoans = fetch_member_loans($pdo, 'lecturer', $lecturerId, 'issued');
$allLoans = fetch_member_loans($pdo, 'lecturer', $lecturerId);
$catalogPreview = $pdo->query('SELECT * FROM books ORDER BY available_quantity DESC, title ASC LIMIT 6')->fetchAll();

$pageTitle = 'Lecturer Dashboard';
$pageHeading = 'Lecturer Dashboard';
$pageDescription = 'Track borrowed books, due dates, and available catalog items.';
$currentRole = 'lecturer';
$activePage = 'dashboard';

require_once __DIR__ . '/../includes/header.php';
?>
<?php if ($metrics['overdue_count'] > 0): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        You have <?= e((string) $metrics['overdue_count']) ?> overdue book(s). Please return them as soon as possible.
    </div>
<?php endif; ?>

<?php if ($metrics['due_soon_count'] > 0): ?>
    <div class="alert alert-warning">
        <i class="bi bi-alarm-fill me-2"></i>
        <?= e((string) $metrics['due_soon_count']) ?> borrowed book(s) are due within the next 3 days.
    </div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card">
            <div class="stats-card__label">Total Borrowed</div>
            <div class="stats-card__value"><?= e((string) $metrics['borrowed_count']) ?></div>
            <div class="small text-muted">All borrowing records</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card">
            <div class="stats-card__label">Active Loans</div>
            <div class="stats-card__value"><?= e((string) count($activeLoans)) ?></div>
            <div class="small text-muted">Books currently with you</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card">
            <div class="stats-card__label">Due Soon</div>
            <div class="stats-card__value"><?= e((string) $metrics['due_soon_count']) ?></div>
            <div class="small text-muted">Need attention soon</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card">
            <div class="stats-card__label">Available Books</div>
            <div class="stats-card__value"><?= e((string) $metrics['available_books']) ?></div>
            <div class="small text-muted">Copies available in library</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-xxl-7">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="mb-1">Borrowed Books</h4>
                    <p class="text-muted mb-0">Your active and recent borrowing records.</p>
                </div>
                <a class="btn btn-outline-secondary btn-sm" href="<?= e(app_url('lecturer/borrowed_books.php')) ?>">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Book</th>
                        <th>Author</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$allLoans): ?>
                        <tr>
                            <td colspan="4" class="empty-state">No borrowed books yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach (array_slice($allLoans, 0, 6) as $loan): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($loan['title']) ?></td>
                                <td><?= e($loan['author']) ?></td>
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
    </div>

    <div class="col-12 col-xxl-5">
        <div class="catalog-card h-100">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="mb-1">Library Catalog</h4>
                    <p class="text-muted mb-0">Preview books currently available in the library.</p>
                </div>
                <a class="btn btn-outline-secondary btn-sm" href="<?= e(app_url('lecturer/catalog.php')) ?>">Browse Catalog</a>
            </div>
            <div class="row g-3">
                <?php if (!$catalogPreview): ?>
                    <div class="col-12">
                        <div class="empty-state">No books available right now.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($catalogPreview as $book): ?>
                        <div class="col-12">
                            <div class="catalog-book">
                                <div class="d-flex justify-content-between gap-3">
                                    <div>
                                        <div class="fw-semibold"><?= e($book['title']) ?></div>
                                        <div class="catalog-book__meta"><?= e($book['author']) ?> • <?= e($book['category']) ?></div>
                                    </div>
                                    <span class="status-chip <?= (int) $book['available_quantity'] > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                                        <?= e((string) $book['available_quantity']) ?> available
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

