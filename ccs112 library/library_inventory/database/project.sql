-- Library Book Inventory - database structure and sample data
CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

DROP TABLE IF EXISTS books;
CREATE TABLE books (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title          VARCHAR(150) NOT NULL,
  author         VARCHAR(100) NOT NULL,
  isbn           VARCHAR(17)  NOT NULL,
  genre          VARCHAR(50)  NOT NULL,
  published_year SMALLINT UNSIGNED NOT NULL,
  copies         INT UNSIGNED NOT NULL DEFAULT 1,
  status         ENUM('Available','Borrowed','Reserved') NOT NULL DEFAULT 'Available',
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO books (title, author, isbn, genre, published_year, copies, status) VALUES
('Clean Code', 'Robert C. Martin', '978-0132350884', 'Technology', 2008, 3, 'Available'),
('Noli Me Tangere', 'Jose Rizal', '978-9715690052', 'Fiction', 1887, 5, 'Borrowed'),
('A Brief History of Time', 'Stephen Hawking', '978-0553380163', 'Science', 1988, 2, 'Available');
