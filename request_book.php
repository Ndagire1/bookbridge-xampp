<?php
// This action accepts a book request from a signed-in member.
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('books.php');
}
verify_csrf();

if (current_user()['role'] !== 'member') {
    http_response_code(403);
    exit('Only member accounts can request books.');
}

$bookId = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
if (!$bookId || $bookId < 1) {
    http_response_code(400);
    exit('Invalid book selection.');
}

$pdo = db();
// Check availability and prevent a member from making duplicate active requests.
$book = $pdo->prepare(
    'SELECT copies,
        (copies - (SELECT COUNT(*) FROM borrow_requests
         WHERE book_id = books.id AND status = "approved")) AS available
     FROM books WHERE id = ?'
);
$book->execute([$bookId]);
$book = $book->fetch();
$message = 'Your request could not be submitted. Please check the catalogue and try again.';

if ($book) {
    $existing = $pdo->prepare(
        'SELECT id FROM borrow_requests
         WHERE user_id = ? AND book_id = ? AND status IN ("pending", "approved")'
    );
    $existing->execute([current_user()['id'], $bookId]);
    if ($existing->fetch()) {
        $message = 'You already have an active request for this book.';
    } elseif ((int) $book['available'] < 1) {
        $message = 'This book is currently unavailable.';
    } else {
        $insert = $pdo->prepare('INSERT INTO borrow_requests (user_id, book_id) VALUES (?, ?)');
        $insert->execute([current_user()['id'], $bookId]);
        $message = 'Your request has been sent to the librarian.';
    }
}

$_SESSION['notice'] = $message;
redirect('books.php');
