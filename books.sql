CREATE DATABASE IF NOT EXISTS ipt2
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ipt2;

DROP TABLE IF EXISTS books;
CREATE TABLE books (
    isbn VARCHAR(20) PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    `year` INT NOT NULL,
    copies INT NOT NULL,
    available TINYINT(1) NOT NULL DEFAULT 1,
    subtitle VARCHAR(150) NULL,
    genres VARCHAR(150) NOT NULL,
    shelf_floor INT NOT NULL,
    shelf_section VARCHAR(50) NOT NULL
);

INSERT INTO books (isbn, title, author, `year`, copies, available, subtitle, genres, shelf_floor, shelf_section) VALUES
('978-971-0000-03', 'Florante at Laura', 'Francisco Balagtas', 1838, 4, 1, NULL, 'Poetry,Classic', 2, 'Filipiniana'),
('978-971-0000-04', 'Ibong Adarna', 'Anonymous', 1800, 3, 1, 'A Filipino korido', 'Epic,Classic', 2, 'Filipiniana'),
('978-971-0000-05', 'The Little Prince', 'Antoine de Saint-Exupéry', 1943, 5, 0, NULL, 'Fiction,Philosophy', 1, 'Fiction'),
('978-971-0000-06', 'Introduction to Programming', 'David Evans', 2011, 4, 1, 'A beginner''s guide', 'Technology,Education', 3, 'Computer Studies'),
('978-971-0000-07', 'Harry Potter and the Philosopher''s Stone', 'J. K. Rowling', 1997, 2, 0, NULL, 'Fantasy,Fiction', 1, 'Fiction'),
('978-971-0000-08', 'The Art of Public Speaking', 'Stephen E. Lucas', 2014, 3, 1, NULL, 'Education,Communication', 3, 'General Reference'),
('978-971-0000-09', 'A Brief History of Time', 'Stephen Hawking', 1988, 2, 1, 'From the Big Bang to Black Holes', 'Science,Astronomy', 2, 'Science'),
('978-971-0000-10', 'Dekada 70', 'Lualhati Bautista', 1983, 4, 1, NULL, 'Fiction,Philippine Literature', 2, 'Filipiniana');

