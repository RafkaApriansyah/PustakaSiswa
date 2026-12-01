CREATE DATABASE IF NOT EXISTS perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE perpustakaan;

SET
  FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS loans;

DROP TABLE IF EXISTS books;

DROP TABLE IF EXISTS users;

DROP TABLE IF EXISTS categories;

SET
  FOREIGN_KEY_CHECKS = 1;

CREATE TABLE categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  shelf_code VARCHAR(20) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'petugas', 'anggota') NOT NULL DEFAULT 'anggota',
  student_id VARCHAR(30) NULL UNIQUE,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE books (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  author VARCHAR(140) NOT NULL,
  isbn VARCHAR(30) NULL UNIQUE,
  category_id BIGINT UNSIGNED NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  cover_url VARCHAR(500) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_books_category FOREIGN KEY (category_id) REFERENCES categories (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_books_title (title),
  INDEX idx_books_author (author)
) ENGINE = InnoDB;

CREATE TABLE loans (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  member_id BIGINT UNSIGNED NOT NULL,
  book_id BIGINT UNSIGNED NOT NULL,
  borrow_date DATE NOT NULL,
  due_date DATE NOT NULL,
  return_date DATE NULL,
  status ENUM('borrowed', 'returned') NOT NULL DEFAULT 'borrowed',
  fine INT UNSIGNED NOT NULL DEFAULT 0,
  created_by BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_loans_member FOREIGN KEY (member_id) REFERENCES users (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_loans_operator FOREIGN KEY (created_by) REFERENCES users (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_loans_period (borrow_date, status),
  INDEX idx_loans_member_status (member_id, status)
) ENGINE = InnoDB;

INSERT INTO
  categories (name, shelf_code)
VALUES
  ('Fiksi', 'A-01'),
  ('Teknologi', 'B-02'),
  ('Sains', 'C-03'),
  ('Sejarah', 'D-01'),
  ('Bahasa', 'E-01');

-- Kata sandi seluruh akun demo: password (hash bcrypt)
INSERT INTO
  users (name, email, password, role, student_id)
VALUES
  (
    'Administrator',
    'admin@pustaka.test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    NULL
  ),
  (
    'Petugas Perpustakaan',
    'petugas@pustaka.test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'petugas',
    NULL
  ),
  (
    'Alya Putri',
    'alya@pustaka.test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'anggota',
    '20260101'
  ),
  (
    'Bima Pratama',
    'bima@pustaka.test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'anggota',
    '20260102'
  );

INSERT INTO
  books (title, author, isbn, category_id, stock)
VALUES
  (
    'Laskar Pelangi',
    'Andrea Hirata',
    '9789793062792',
    1,
    8
  ),
  ('Bumi', 'Tere Liye', '9786020332956', 1, 5),
  (
    'Belajar Pemrograman Web',
    'Riyanto',
    '9786230012345',
    2,
    6
  ),
  (
    'Sains di Sekitar Kita',
    'A. Nugraha',
    '9786029876543',
    3,
    4
  ),
  (
    'Sejarah Indonesia Modern',
    'M.C. Ricklefs',
    '9789798888888',
    4,
    3
  ),
  (
    'Bahasa Inggris Praktis',
    'D. Kurniawan',
    '9786025551212',
    5,
    5
  );
