# LibraFlow Library Management System

LibraFlow is a complete full-stack Library Management System built with Core PHP, MySQL, HTML, CSS, Bootstrap 5, and Bootstrap Icons. It includes separate dashboards for admins, students, and lecturers.

## Folder Structure

```text
/admin
/student
/lecturer
/assets
/includes
/database
```

## XAMPP Setup Instructions

1. Copy the project folder to `C:\xampp\htdocs\new-library`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Select the **Import** tab and import `database/library_management.sql`.
5. Open [includes/db.php](/c:/xampp/htdocs/new-library/includes/db.php) and confirm the credentials:
   - Host: `127.0.0.1`
   - Database: `library_management`
   - Username: `root`
   - Password: empty by default in XAMPP
6. Browse to `http://localhost/new-library/`.
7. Log in as the default admin using the credentials above.
8. Register students and lecturers from the public registration pages, or create them directly from the admin panel.

## Main Features

- Admin authentication with protected dashboard
- Student registration, login, and dashboard
- Lecturer registration, login, and dashboard
- Book CRUD with search and quantity tracking
- Issue and return workflow with automatic stock updates
- Reports for issued, returned, and overdue books
- Due-soon and overdue alerts
- Responsive sidebar and navbar layout

## Notes

- The `issued_books.user_id` column can point to either a student or lecturer. Because MySQL cannot enforce a single foreign key against two tables, validation is handled by triggers and application checks.
- Passwords are stored with `password_hash()`.
- All database operations use prepared statements through PDO.

