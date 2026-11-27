<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pdo = db();

$students = $pdo->query('SELECT reg_no, name FROM students ORDER BY name ASC')->fetchAll();
$lecturers = $pdo->query('SELECT lecturer_id, name FROM lecturers ORDER BY name ASC')->fetchAll();
$books = $pdo->query('SELECT id, title, author, available_quantity FROM books WHERE available_quantity > 0 ORDER BY title ASC')->fetchAll();

$form = [
    'user_type' => 'student',
    'student_id' => '',
    'lecturer_id' => '',
    'book_id' => '',
    'return_date' => '',
];

if (is_post_request()) {
    foreach ($form as $key => $value) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    $userType = in_array($form['user_type'], ['student', 'lecturer'], true) ? $form['user_type'] : '';
    $userId = $userType === 'student' ? $form['student_id'] : $form['lecturer_id'];
    $bookId = (int) $form['book_id'];
    $returnDate = $form['return_date'];

    if ($userType === '' || $userId === '' || $bookId <= 0 || $returnDate === '') {
        set_flash('error', 'Please select a borrower, book, and return date.');
    } elseif (strtotime($returnDate) < strtotime(date('Y-m-d'))) {
        set_flash('error', 'Return date cannot be earlier than today.');
    } else {
        try {
            $pdo->beginTransaction();

            // Lock the selected book row so concurrent issue requests cannot oversubscribe stock.
            $bookStatement = $pdo->prepare('SELECT * FROM books WHERE id = :id FOR UPDATE');
            $bookStatement->execute(['id' => $bookId]);
            $book = $bookStatement->fetch();

            if (!$book || (int) $book['available_quantity'] <= 0) {
                throw new RuntimeException('Selected book is no longer available.');
            }

            if ($userType === 'student') {
                $userStatement = $pdo->prepare('SELECT COUNT(*) FROM students WHERE reg_no = :user_id');
            } else {
                $userStatement = $pdo->prepare('SELECT COUNT(*) FROM lecturers WHERE lecturer_id = :user_id');
            }
            $userStatement->execute(['user_id' => $userId]);

            if ((int) $userStatement->fetchColumn() === 0) {
                throw new RuntimeException('Selected user was not found.');
            }

            $duplicateStatement = $pdo->prepare(
                'SELECT COUNT(*)
                 FROM issued_books
                 WHERE book_id = :book_id AND user_type = :user_type AND user_id = :user_id AND status = "issued"'
            );
            $duplicateStatement->execute([
                'book_id' => $bookId,
                'user_type' => $userType,
                'user_id' => $userId,
            ]);

            if ((int) $duplicateStatement->fetchColumn() > 0) {
                throw new RuntimeException('This borrower already has an active issue for the selected book.');
            }

            $issueStatement = $pdo->prepare(
                'INSERT INTO issued_books (book_id, user_type, user_id, issue_date, return_date, status)
                 VALUES (:book_id, :user_type, :user_id, CURDATE(), :return_date, "issued")'
            );
            $issueStatement->execute([
                'book_id' => $bookId,
                'user_type' => $userType,
                'user_id' => $userId,
                'return_date' => $returnDate,
            ]);

            // Keep available copies aligned with active loan records.
            $stockStatement = $pdo->prepare('UPDATE books SET available_quantity = available_quantity - 1 WHERE id = :id');
            $stockStatement->execute(['id' => $bookId]);

            $pdo->commit();
            set_flash('success', 'Book issued successfully.');
            redirect('admin/issue_book.php');
        } catch (Throwable $throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            set_flash('error', $throwable->getMessage());
        }
    }
}

$pageTitle = 'Issue Book';
$pageHeading = 'Issue Book';
$pageDescription = 'Assign an available book to a student or lecturer and set the return date.';
$currentRole = 'admin';
$activePage = 'issue_book';

$pageScripts = <<<HTML
<script>
document.addEventListener('DOMContentLoaded', function () {
    const userTypeSelect = document.getElementById('userType');
    const studentWrapper = document.getElementById('studentSelectWrapper');
    const lecturerWrapper = document.getElementById('lecturerSelectWrapper');
    const studentSelect = document.getElementById('studentSelect');
    const lecturerSelect = document.getElementById('lecturerSelect');

    function syncBorrowerFields() {
        const isStudent = userTypeSelect.value === 'student';

        studentWrapper.classList.toggle('d-none', !isStudent);
        lecturerWrapper.classList.toggle('d-none', isStudent);
        studentSelect.disabled = !isStudent;
        lecturerSelect.disabled = isStudent;
    }

    userTypeSelect.addEventListener('change', syncBorrowerFields);
    syncBorrowerFields();
});
</script>
HTML;

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="surface-card">
            <?php if (!$students && !$lecturers): ?>
                <div class="alert alert-warning mb-0">Add students or lecturers before issuing books.</div>
            <?php elseif (!$books): ?>
                <div class="alert alert-warning mb-0">No books are currently available for issue.</div>
            <?php else: ?>
                <form method="post" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Borrower Type</label>
                        <select name="user_type" id="userType" class="form-select" required>
                            <option value="student" <?= $form['user_type'] === 'student' ? 'selected' : '' ?>>Student</option>
                            <option value="lecturer" <?= $form['user_type'] === 'lecturer' ? 'selected' : '' ?>>Lecturer</option>
                        </select>
                    </div>

                    <div class="col-md-6" id="studentSelectWrapper">
                        <label class="form-label">Select Student</label>
                        <select name="student_id" id="studentSelect" class="form-select">
                            <option value="">Choose student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= e($student['reg_no']) ?>" <?= $form['student_id'] === $student['reg_no'] ? 'selected' : '' ?>>
                                    <?= e($student['name'] . ' (' . $student['reg_no'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 d-none" id="lecturerSelectWrapper">
                        <label class="form-label">Select Lecturer</label>
                        <select name="lecturer_id" id="lecturerSelect" class="form-select">
                            <option value="">Choose lecturer</option>
                            <?php foreach ($lecturers as $lecturer): ?>
                                <option value="<?= e($lecturer['lecturer_id']) ?>" <?= $form['lecturer_id'] === $lecturer['lecturer_id'] ? 'selected' : '' ?>>
                                    <?= e($lecturer['name'] . ' (' . $lecturer['lecturer_id'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Select Book</label>
                        <select name="book_id" class="form-select" required>
                            <option value="">Choose book</option>
                            <?php foreach ($books as $book): ?>
                                <option value="<?= e((string) $book['id']) ?>" <?= $form['book_id'] === (string) $book['id'] ? 'selected' : '' ?>>
                                    <?= e($book['title'] . ' by ' . $book['author'] . ' (' . $book['available_quantity'] . ' available)') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Return Date</label>
                        <input type="date" name="return_date" class="form-control" min="<?= e(date('Y-m-d')) ?>" value="<?= e($form['return_date']) ?>" required>
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                        <button type="submit" class="btn btn-brand">Issue Book</button>
                        <a class="btn btn-outline-secondary" href="<?= e(app_url('admin/return_book.php')) ?>">Go to Return Management</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
