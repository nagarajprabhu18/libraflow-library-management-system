<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();
$bookId = (int) ($_GET['id'] ?? 0);

$statement = $pdo->prepare('SELECT * FROM books WHERE id = :id LIMIT 1');
$statement->execute(['id' => $bookId]);
$book = $statement->fetch();

if (!$book) {
    set_flash('error', 'Book not found.');
    redirect('admin/manage_books.php');
}

$form = [
    'title' => $book['title'],
    'author' => $book['author'],
    'category' => $book['category'],
    'isbn' => $book['isbn'],
    'total_quantity' => (string) $book['total_quantity'],
];

if (is_post_request()) {
    foreach ($form as $key => $value) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    $newTotalQuantity = (int) $form['total_quantity'];
    $activeIssueStatement = $pdo->prepare('SELECT COUNT(*) FROM issued_books WHERE book_id = :book_id AND status = "issued"');
    $activeIssueStatement->execute(['book_id' => $bookId]);
    $activeIssues = (int) $activeIssueStatement->fetchColumn();

    if (in_array('', [$form['title'], $form['author'], $form['category'], $form['isbn']], true) || $newTotalQuantity <= 0) {
        set_flash('error', 'Please complete all fields and provide a valid quantity.');
    } elseif ($newTotalQuantity < $activeIssues) {
        set_flash('error', 'Total quantity cannot be less than the number of currently issued copies.');
    } else {
        try {
            $availableQuantity = $newTotalQuantity - $activeIssues;

            $updateStatement = $pdo->prepare(
                'UPDATE books
                 SET title = :title,
                     author = :author,
                     category = :category,
                     isbn = :isbn,
                     total_quantity = :total_quantity,
                     available_quantity = :available_quantity
                 WHERE id = :id'
            );
            $updateStatement->execute([
                'title' => $form['title'],
                'author' => $form['author'],
                'category' => $form['category'],
                'isbn' => $form['isbn'],
                'total_quantity' => $newTotalQuantity,
                'available_quantity' => $availableQuantity,
                'id' => $bookId,
            ]);

            set_flash('success', 'Book updated successfully.');
            redirect('admin/manage_books.php');
        } catch (PDOException $exception) {
            set_flash('error', 'Unable to update book. ISBN may already exist.');
        }
    }
}

$pageTitle = 'Edit Book';
$pageHeading = 'Edit Book';
$pageDescription = 'Adjust book details and keep quantity tracking consistent with active loans.';
$currentRole = 'admin';
$activePage = 'manage_books';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="surface-card">
            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Book Title</label>
                    <input type="text" name="title" class="form-control" value="<?= e($form['title']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control" value="<?= e($form['author']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="<?= e($form['category']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control" value="<?= e($form['isbn']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Total Quantity</label>
                    <input type="number" min="1" name="total_quantity" class="form-control" value="<?= e($form['total_quantity']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Currently Available</label>
                    <input type="text" class="form-control" value="<?= e((string) $book['available_quantity']) ?>" disabled>
                </div>
                <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                    <button type="submit" class="btn btn-brand">Update Book</button>
                    <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/manage_books.php')) ?>">Back to Manage Books</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

