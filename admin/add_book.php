<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();

$form = [
    'title' => '',
    'author' => '',
    'category' => '',
    'isbn' => '',
    'total_quantity' => '',
];

if (is_post_request()) {
    foreach ($form as $key => $value) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    $totalQuantity = (int) $form['total_quantity'];

    if (in_array('', [$form['title'], $form['author'], $form['category'], $form['isbn']], true) || $totalQuantity <= 0) {
        set_flash('error', 'Please complete all fields and provide a valid quantity.');
    } else {
        try {
            $statement = $pdo->prepare(
                'INSERT INTO books (title, author, category, isbn, total_quantity, available_quantity, added_date)
                 VALUES (:title, :author, :category, :isbn, :total_quantity, :available_quantity, CURDATE())'
            );
            $statement->execute([
                'title' => $form['title'],
                'author' => $form['author'],
                'category' => $form['category'],
                'isbn' => $form['isbn'],
                'total_quantity' => $totalQuantity,
                'available_quantity' => $totalQuantity,
            ]);

            set_flash('success', 'Book added successfully.');
            redirect('admin/manage_books.php');
        } catch (PDOException $exception) {
            set_flash('error', 'Unable to add book. ISBN may already exist.');
        }
    }
}

$pageTitle = 'Add Book';
$pageHeading = 'Add New Book';
$pageDescription = 'Create a catalog entry and set the initial quantity.';
$currentRole = 'admin';
$activePage = 'add_book';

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
                <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                    <button type="submit" class="btn btn-brand">Save Book</button>
                    <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/manage_books.php')) ?>">Back to Manage Books</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

