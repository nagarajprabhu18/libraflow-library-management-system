<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function project_base_url(): string
{
    static $baseUrl = null;

    if ($baseUrl !== null) {
        return $baseUrl;
    }

    $projectRoot = realpath(dirname(__DIR__));
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;

    if ($projectRoot && $documentRoot) {
        $normalizedProject = str_replace('\\', '/', $projectRoot);
        $normalizedDocumentRoot = str_replace('\\', '/', $documentRoot);

        if (str_starts_with(strtolower($normalizedProject), strtolower($normalizedDocumentRoot))) {
            $relativePath = trim(substr($normalizedProject, strlen($normalizedDocumentRoot)), '/');
            $baseUrl = $relativePath === '' ? '' : '/' . $relativePath;

            return $baseUrl;
        }
    }

    $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $baseUrl = $scriptDirectory === '/' ? '' : rtrim($scriptDirectory, '/');

    return $baseUrl;
}

function app_url(string $path = ''): string
{
    $baseUrl = project_base_url();
    $normalizedPath = ltrim($path, '/');

    if ($normalizedPath === '') {
        return $baseUrl === '' ? '/' : $baseUrl;
    }

    return ($baseUrl === '' ? '' : $baseUrl) . '/' . $normalizedPath;
}

function redirect(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}

function is_post_request(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

function render_flash_messages(): void
{
    if (empty($_SESSION['flash_messages'])) {
        return;
    }

    $classMap = [
        'success' => 'success',
        'error' => 'danger',
        'warning' => 'warning',
        'info' => 'info',
    ];

    foreach ($_SESSION['flash_messages'] as $flash) {
        $class = $classMap[$flash['type']] ?? 'secondary';
        echo '<div class="alert alert-' . e($class) . ' alert-dismissible fade show shadow-sm" role="alert">';
        echo e($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
    }

    unset($_SESSION['flash_messages']);
}

function format_date(?string $date, string $format = 'd M Y'): string
{
    if (empty($date)) {
        return 'N/A';
    }

    return date($format, strtotime($date));
}

function days_until(?string $date): ?int
{
    if (empty($date)) {
        return null;
    }

    $today = new DateTimeImmutable('today');
    $target = new DateTimeImmutable($date);

    return (int) $today->diff($target)->format('%r%a');
}

function is_overdue(?string $date, string $status = 'issued'): bool
{
    $days = days_until($date);

    return $status === 'issued' && $days !== null && $days < 0;
}

function is_due_soon(?string $date, string $status = 'issued'): bool
{
    $days = days_until($date);

    return $status === 'issued' && $days !== null && $days >= 0 && $days <= 3;
}

function due_badge_class(?string $date, string $status): string
{
    if ($status === 'returned') {
        return 'bg-success-subtle text-success';
    }

    if (is_overdue($date, $status)) {
        return 'bg-danger-subtle text-danger';
    }

    if (is_due_soon($date, $status)) {
        return 'bg-warning-subtle text-warning';
    }

    return 'bg-primary-subtle text-primary';
}

function issue_status_label(?string $date, string $status): string
{
    if ($status === 'returned') {
        return 'Returned';
    }

    if (is_overdue($date, $status)) {
        return 'Overdue';
    }

    if (is_due_soon($date, $status)) {
        return 'Due Soon';
    }

    return 'Issued';
}

function sidebar_links(string $role): array
{
    $links = [
        'admin' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'speedometer2', 'path' => 'admin/dashboard.php'],
            ['key' => 'add_book', 'label' => 'Add Book', 'icon' => 'journal-plus', 'path' => 'admin/add_book.php'],
            ['key' => 'manage_books', 'label' => 'Manage Books', 'icon' => 'bookshelf', 'path' => 'admin/manage_books.php'],
            ['key' => 'add_student', 'label' => 'Add Student', 'icon' => 'person-plus', 'path' => 'admin/add_student.php'],
            ['key' => 'manage_students', 'label' => 'Manage Students', 'icon' => 'people', 'path' => 'admin/manage_students.php'],
            ['key' => 'add_lecturer', 'label' => 'Add Lecturer', 'icon' => 'person-workspace', 'path' => 'admin/add_lecturer.php'],
            ['key' => 'manage_lecturers', 'label' => 'Manage Lecturers', 'icon' => 'person-badge', 'path' => 'admin/manage_lecturers.php'],
            ['key' => 'issue_book', 'label' => 'Issue Book', 'icon' => 'send-plus', 'path' => 'admin/issue_book.php'],
            ['key' => 'return_book', 'label' => 'Return Book', 'icon' => 'arrow-counterclockwise', 'path' => 'admin/return_book.php'],
            ['key' => 'reports', 'label' => 'Reports', 'icon' => 'bar-chart', 'path' => 'admin/reports.php'],
        ],
        'student' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid', 'path' => 'student/dashboard.php'],
            ['key' => 'borrowed_books', 'label' => 'Borrowed Books', 'icon' => 'journal-text', 'path' => 'student/borrowed_books.php'],
            ['key' => 'catalog', 'label' => 'Library Catalog', 'icon' => 'collection', 'path' => 'student/catalog.php'],
        ],
        'lecturer' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid', 'path' => 'lecturer/dashboard.php'],
            ['key' => 'borrowed_books', 'label' => 'Borrowed Books', 'icon' => 'journal-text', 'path' => 'lecturer/borrowed_books.php'],
            ['key' => 'catalog', 'label' => 'Library Catalog', 'icon' => 'collection', 'path' => 'lecturer/catalog.php'],
        ],
    ];

    return $links[$role] ?? [];
}

function dashboard_path_for_role(?string $role): string
{
    return match ($role) {
        'admin' => 'admin/dashboard.php',
        'student' => 'student/dashboard.php',
        'lecturer' => 'lecturer/dashboard.php',
        default => 'index.php',
    };
}

function member_id_column(string $role): string
{
    return $role === 'lecturer' ? 'lecturer_id' : 'reg_no';
}

function fetch_member_loans(PDO $pdo, string $role, string $userId, ?string $status = null): array
{
    // Shared loan query keeps student and lecturer portals consistent.
    $sql = 'SELECT
                ib.*,
                b.title,
                b.author,
                b.category,
                b.isbn
            FROM issued_books ib
            INNER JOIN books b ON b.id = ib.book_id
            WHERE ib.user_type = :user_type AND ib.user_id = :user_id';

    $params = [
        'user_type' => $role,
        'user_id' => $userId,
    ];

    if ($status !== null) {
        $sql .= ' AND ib.status = :status';
        $params['status'] = $status;
    }

    $sql .= ' ORDER BY CASE WHEN ib.status = "issued" THEN 0 ELSE 1 END, ib.return_date ASC, ib.id DESC';

    $statement = $pdo->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function fetch_member_metrics(PDO $pdo, string $role, string $userId): array
{
    $statement = $pdo->prepare(
        'SELECT
            COUNT(*) AS borrowed_count,
            SUM(CASE WHEN status = "issued" AND return_date < CURDATE() THEN 1 ELSE 0 END) AS overdue_count,
            SUM(CASE WHEN status = "issued" AND return_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY) THEN 1 ELSE 0 END) AS due_soon_count
         FROM issued_books
         WHERE user_type = :user_type AND user_id = :user_id'
    );
    $statement->execute([
        'user_type' => $role,
        'user_id' => $userId,
    ]);

    $metrics = $statement->fetch() ?: [];

    $availableBooks = (int) $pdo->query('SELECT COALESCE(SUM(available_quantity), 0) FROM books')->fetchColumn();

    return [
        'borrowed_count' => (int) ($metrics['borrowed_count'] ?? 0),
        'overdue_count' => (int) ($metrics['overdue_count'] ?? 0),
        'due_soon_count' => (int) ($metrics['due_soon_count'] ?? 0),
        'available_books' => $availableBooks,
    ];
}

function fetch_catalog_books(PDO $pdo, string $search = ''): array
{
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

    $sql .= ' ORDER BY title ASC';

    $statement = $pdo->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}
