CREATE DATABASE IF NOT EXISTS bookbridge
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bookbridge;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('member', 'librarian') NOT NULL DEFAULT 'member',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    description TEXT NULL,
    copies INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS borrow_requests (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'returned') NOT NULL DEFAULT 'pending',
    requested_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT fk_requests_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_requests_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_requests_book_status (book_id, status),
    INDEX idx_requests_user_status (user_id, status)
) ENGINE=InnoDB;

-- Add starter titles only if they are not already in the catalogue.
INSERT INTO books (title, author, description, copies)
SELECT 'The Secret Garden', 'Frances Hodgson Burnett', 'A classic story about friendship, nature, and finding a place to belong.', 3
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'The Secret Garden' AND author = 'Frances Hodgson Burnett');

INSERT INTO books (title, author, description, copies)
SELECT 'A Wizard of Earthsea', 'Ursula K. Le Guin', 'A thoughtful fantasy adventure set across a world of islands and dragons.', 2
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'A Wizard of Earthsea' AND author = 'Ursula K. Le Guin');

INSERT INTO books (title, author, description, copies)
SELECT 'Pride and Prejudice', 'Jane Austen', 'A witty and enduring novel of first impressions, family, and love.', 4
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Pride and Prejudice' AND author = 'Jane Austen');

INSERT INTO books (title, author, description, copies)
SELECT 'The Little Prince', 'Antoine de Saint-Exupéry', 'A poetic tale about seeing the world with curiosity and care.', 2
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'The Little Prince' AND author = 'Antoine de Saint-Exupéry');

INSERT INTO books (title, author, description, copies)
SELECT 'Anne of Green Gables', 'L. M. Montgomery', 'An imaginative orphan finds a home and new friends on Prince Edward Island.', 3
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Anne of Green Gables' AND author = 'L. M. Montgomery');

INSERT INTO books (title, author, description, copies)
SELECT 'The Hobbit', 'J. R. R. Tolkien', 'A quiet hobbit joins an unexpected journey with a band of dwarves.', 2
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'The Hobbit' AND author = 'J. R. R. Tolkien');

INSERT INTO books (title, author, description, copies)
SELECT 'Charlotte''s Web', 'E. B. White', 'A gentle story of friendship between a pig and a very clever spider.', 3
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Charlotte''s Web' AND author = 'E. B. White');
