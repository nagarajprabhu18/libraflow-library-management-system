<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();

if (is_post_request() && isset($_POST['delete_book_id'])) {
    $bookId = (int) $_POST['delete_book_id'];

    $activeIssueStatement = $pdo->prepare('SELECT COUNT(*) FROM issued_books WHERE book_id = :book_id AND status = "issued"');
    $activeIssueStatement->execute(['book_id' => $bookId]);
    $activeIssues = (int) $activeIssueStatement->fetchColumn();

    if ($activeIssues > 0) {
        set_flash('error', 'This book cannot be deleted while copies are still issued.');
    } else {
        $deleteStatement = $pdo->prepare('DELETE FROM books WHERE id = :id');
        $deleteStatement->execute(['id' => $bookId]);
        set_flash('success', 'Book deleted successfully.');
    }

    redirect('admin/manage_books.php');
}

$search = trim($_GET['search'] ?? '');

$sql = 'SELECT * FROM books';
$params = [];

if ($search !== '') {
    $sql .= ' WHERE title LIKE :title_term OR author LIKE :author_term OR category LIKE :category_term OR isbn LIKE :isbn_term';
    $wildcardSearch = '%' . $search . '%';
    $params['title_term'] = $wildcardSearch;
    $params['author_term'] = $wildcardSearch;
    $params['category_term'] = $wildcardSearch;
    $params['isbn_term'] = $wildcardSearch;
}

$sql .= ' ORDER BY added_date DESC, id DESC';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$books = $statement->fetchAll();

$pageTitle = 'Manage Books';
$pageHeading = 'Manage Books';
$pageDescription = 'Search, edit, update quantities, and delete books from the catalog.';
$currentRole = 'admin';
$activePage = 'manage_books';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="table-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <form method="get" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" class="form-control" placeholder="Search title, author, category, ISBN" value="<?= e($search) ?>" style="min-width: 280px;">
            <button type="submit" class="btn btn-brand">Search</button>
            <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/manage_books.php')) ?>">Reset</a>
        </form>
        <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/add_book.php')) ?>"><i class="bi bi-plus-lg me-1"></i>Add Book</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>ISBN</th>
                <th>Total</th>
                <th>Available</th>
                <th>Added</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$books): ?>
                <tr>
                    <td colspan="8" class="empty-state">No books found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($book['title']) ?></td>
                        <td><?= e($book['author']) ?></td>
                        <td><?= e($book['category']) ?></td>
                        <td><?= e($book['isbn']) ?></td>
                        <td><?= e((string) $book['total_quantity']) ?></td>
                        <td><?= e((string) $book['available_quantity']) ?></td>
                        <td><?= e(format_date($book['added_date'])) ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a class="btn btn-sm btn-outline-secondary" href="<?= e(app_url('admin/edit_book.php?id=' . $book['id'])) ?>">Edit</a>
                                <form method="post" onsubmit="return confirm('Delete this book?');">
                                    <input type="hidden" name="delete_book_id" value="<?= e((string) $book['id']) ?>">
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
