-- =====================================================================
-- CN5006 Part A - Municipal Library of Athens
-- Database export (MySQL / MariaDB)
--
-- Creates the database, all the tables of the application and some
-- sample data. The script is safe to run more than once: it does not
-- fail if the database already exists, and it re-creates the tables.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS cn5006_library
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE cn5006_library;

-- Drop the old tables first (if they exist) so the script can be re-run
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- roles: the two user roles of the application
-- ---------------------------------------------------------------------
CREATE TABLE roles (
    role_id   INT         NOT NULL AUTO_INCREMENT,
    role_name VARCHAR(30) NOT NULL,
    PRIMARY KEY (role_id),
    UNIQUE KEY uq_role_name (role_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- users: registered accounts (password is stored only as a hash)
-- ---------------------------------------------------------------------
CREATE TABLE users (
    user_id       INT          NOT NULL AUTO_INCREMENT,
    username      VARCHAR(30)  NOT NULL,
    email         VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role_id       INT          NOT NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_username (username),
    UNIQUE KEY uq_email (email),
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (role_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- books: every row is ONE physical copy of a book.
-- status shows if the copy can be reserved: only copies with
-- status 'available' can get a new reservation. A copy with an active
-- reservation is 'reserved' and a copy that is on loan is 'loaned'.
-- ---------------------------------------------------------------------
CREATE TABLE books (
    book_id          INT          NOT NULL AUTO_INCREMENT,
    title            VARCHAR(200) NOT NULL,
    author           VARCHAR(150) NOT NULL,
    category         VARCHAR(50)  NOT NULL,
    publication_year SMALLINT     NULL,
    status           ENUM('available', 'reserved', 'loaned') NOT NULL DEFAULT 'available',
    PRIMARY KEY (book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- reservations: a member reserves a book copy (Part B)
-- ---------------------------------------------------------------------
CREATE TABLE reservations (
    reservation_id   INT      NOT NULL AUTO_INCREMENT,
    user_id          INT      NOT NULL,
    book_id          INT      NOT NULL,
    reservation_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status           ENUM('active', 'completed', 'cancelled') NOT NULL DEFAULT 'active',
    PRIMARY KEY (reservation_id),
    CONSTRAINT fk_reservations_user FOREIGN KEY (user_id) REFERENCES users (user_id),
    CONSTRAINT fk_reservations_book FOREIGN KEY (book_id) REFERENCES books (book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- loans: a book copy lent to a member (Part B)
-- return_date stays NULL until the book is returned
-- ---------------------------------------------------------------------
CREATE TABLE loans (
    loan_id     INT  NOT NULL AUTO_INCREMENT,
    user_id     INT  NOT NULL,
    book_id     INT  NOT NULL,
    loan_date   DATE NOT NULL,
    due_date    DATE NOT NULL,
    return_date DATE NULL,
    status      ENUM('active', 'returned') NOT NULL DEFAULT 'active',
    PRIMARY KEY (loan_id),
    CONSTRAINT fk_loans_user FOREIGN KEY (user_id) REFERENCES users (user_id),
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books (book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- Sample data
-- =====================================================================

-- The role ids must match ROLE_MEMBER and ROLE_LIBRARIAN in includes/config.php
INSERT INTO roles (role_id, role_name) VALUES
    (1, 'Member'),
    (2, 'Librarian');

-- Demo accounts (passwords: Member123 and Librarian123, stored as hashes)
INSERT INTO users (user_id, username, email, password_hash, role_id) VALUES
    (1, 'demo_member', 'member@example.com', '$2y$10$AM37FPMevNcwouZEatGgyeKMShQY4eLzyLOP8sRKZA5xsJLfzGCyy', 1),
    (2, 'demo_librarian', 'librarian@example.com', '$2y$10$iijCRnuxFeObuXAXy6soaeeZuLebSnT2Sx8fH5ZBDlorOFy5g3/Kq', 2);

-- Book copies (two copies of "Zorba the Greek" = two rows)
INSERT INTO books (book_id, title, author, category, publication_year, status) VALUES
    (1, 'Zorba the Greek', 'Nikos Kazantzakis', 'Novel', 1946, 'available'),
    (2, 'Zorba the Greek', 'Nikos Kazantzakis', 'Novel', 1946, 'available'),
    (3, 'The Murderess', 'Alexandros Papadiamantis', 'Novel', 1903, 'available'),
    (4, 'The Mermaid Madonna', 'Stratis Myrivilis', 'Novel', 1949, 'available'),
    (5, 'Axion Esti', 'Odysseas Elytis', 'Poetry', 1959, 'available'),
    (6, 'Nineteen Eighty-Four', 'George Orwell', 'Novel', 1949, 'loaned'),
    (7, 'The Little Prince', 'Antoine de Saint-Exupery', 'Children', 1943, 'reserved'),
    (8, 'A Brief History of Time', 'Stephen Hawking', 'Science', 1988, 'available');

-- One active reservation and one active loan (the copies above are not available)
INSERT INTO reservations (reservation_id, user_id, book_id, reservation_date, status) VALUES
    (1, 1, 7, '2026-12-01 10:30:00', 'active');

INSERT INTO loans (loan_id, user_id, book_id, loan_date, due_date, return_date, status) VALUES
    (1, 1, 6, '2026-11-25', '2026-12-09', NULL, 'active');
