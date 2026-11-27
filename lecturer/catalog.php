<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('lecturer');

$pdo = db();
$search = trim($_GET['search'] ?? '');
$books = fetch_catalog_books($pdo, $search);

$pageTitle = 'Library Catalog';
$pageHeading = 'Library Catalog';
$pageDescription = 'Browse all books in the library and check availability before visiting the desk.';
$currentRole = 'lecturer';
$activePage = 'catalog';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="catalog-card mb-4">
    <form method="get" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search by title, author, category, ISBN" value="<?= e($search) ?>" style="min-width: 280px;">
        <button type="submit" class="btn btn-brand">Search</button>
        <a class="btn btn-outline-secondary" href="<?= e(app_url('lecturer/catalog.php')) ?>">Reset</a>
    </form>
</div>

<div class="row g-4">
    <?php if (!$books): ?>
        <div class="col-12">
            <div class="catalog-card empty-state">No books found for your search.</div>
        </div>
    <?php else: ?>
        <?php foreach ($books as $book): ?>
            <div class="col-md-6 col-xl-4">
                <div class="catalog-book">
                    <div class="d-flex justify-content-between gap-3 mb-3">
                        <span class="badge text-bg-light border"><?= e($book['category']) ?></span>
                        <span class="status-chip <?= (int) $book['available_quantity'] > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                            <?= e((string) $book['available_quantity']) ?> available
                        </span>
                    </div>
                    <h5 class="mb-1"><?= e($book['title']) ?></h5>
                    <p class="catalog-book__meta mb-3"><?= e($book['author']) ?></p>
                    <div class="small text-muted mb-1">ISBN: <?= e($book['isbn']) ?></div>
                    <div class="small text-muted">Total Copies: <?= e((string) $book['total_quantity']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

