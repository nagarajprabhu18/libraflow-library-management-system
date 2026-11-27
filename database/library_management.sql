DROP DATABASE IF EXISTS library_management;
CREATE DATABASE library_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_management;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE students (
    reg_no VARCHAR(30) PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE lecturers (
    lecturer_id VARCHAR(30) PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(180) NOT NULL,
    category VARCHAR(120) NOT NULL,
    isbn VARCHAR(50) NOT NULL UNIQUE,
    total_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    available_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    added_date DATE NOT NULL,
    CHECK (available_quantity <= total_quantity)
);

CREATE TABLE issued_books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id INT UNSIGNED NOT NULL,
    user_type ENUM('student', 'lecturer') NOT NULL,
    user_id VARCHAR(30) NOT NULL,
    issue_date DATE NOT NULL,
    return_date DATE NOT NULL,
    status ENUM('issued', 'returned') NOT NULL DEFAULT 'issued',
    returned_at DATE DEFAULT NULL,
    CONSTRAINT fk_issued_books_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_issued_books_lookup (user_type, user_id),
    INDEX idx_issued_books_status (status, return_date)
);

DELIMITER //

CREATE TRIGGER trg_issued_books_before_insert
BEFORE INSERT ON issued_books
FOR EACH ROW
BEGIN
    DECLARE matched_user INT DEFAULT 0;

    IF NEW.user_type = 'student' THEN
        SELECT COUNT(*) INTO matched_user FROM students WHERE reg_no = NEW.user_id;
    ELSEIF NEW.user_type = 'lecturer' THEN
        SELECT COUNT(*) INTO matched_user FROM lecturers WHERE lecturer_id = NEW.user_id;
    END IF;

    IF matched_user = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Selected library member does not exist.';
    END IF;
END//

CREATE TRIGGER trg_issued_books_before_update
BEFORE UPDATE ON issued_books
FOR EACH ROW
BEGIN
    DECLARE matched_user INT DEFAULT 0;

    IF NEW.user_type = 'student' THEN
        SELECT COUNT(*) INTO matched_user FROM students WHERE reg_no = NEW.user_id;
    ELSEIF NEW.user_type = 'lecturer' THEN
        SELECT COUNT(*) INTO matched_user FROM lecturers WHERE lecturer_id = NEW.user_id;
    END IF;

    IF matched_user = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Selected library member does not exist.';
    END IF;
END//

DELIMITER ;

INSERT INTO books (title, author, category, isbn, total_quantity, available_quantity, added_date) VALUES
('Clean Code', 'Robert C. Martin', 'Software Engineering', '9780132350884', 8, 8, CURRENT_DATE),
('Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', '9780262046305', 5, 5, CURRENT_DATE),
('Design Patterns', 'Erich Gamma', 'Programming', '9780201633610', 6, 6, CURRENT_DATE);
