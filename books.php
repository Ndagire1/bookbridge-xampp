<?php
// Load shared helpers for database access, login checks, and safe output.
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Browse books';
$search = trim((string) ($_GET['q'] ?? ''));

// Get catalogue details and subtract approved loans from each book's copy count.
$sql = 'SELECT b.id, b.title, b.author, b.description, b.copies,
        (b.copies - (SELECT COUNT(*) FROM borrow_requests br
          WHERE br.book_id = b.id AND br.status = "approved")) AS available
        FROM books b';
$params = [];
if ($search !== '') {
    // Use placeholders so search text is safely passed to the database.
    $sql .= ' WHERE b.title LIKE ? OR b.author LIKE ?';
    $params = ['%' . $search . '%', '%' . $search . '%'];
}
$sql .= ' ORDER BY b.title';
$statement = db()->prepare($sql);
$statement->execute($params);
$books = $statement->fetchAll();

// The header and footer are shared layout pieces used on other pages too.
require __DIR__ . '/includes/header.php';
?>
<main class="page-wrap">
    <div class="page-heading">
        <p class="eyebrow">The catalogue</p>
        <h1>Browse our books</h1>
        <p>Find a title, meet a new author, and send a request when you’re ready.</p>
    </div>

    <form class="search-form" method="get" action="books.php">
        <label class="sr-only" for="q">Search by title or author</label>
        <input id="q" name="q" type="search" value="<?= e($search) ?>" placeholder="Search by title or author">
        <button class="button" type="submit">Search</button>
    </form>

    <?php if ($books): ?>
        <div class="catalogue">
            <!-- Display each book returned by the database query above. -->
            <?php foreach ($books as $book): ?>
                <article class="catalogue-card">
                    <div class="cover cover-<?= (int) $book['id'] % 4 ?>" aria-hidden="true">
                        <span><?= e(strtoupper($book['title'])) ?></span>
                    </div>
                    <div class="catalogue-info">
                        <p class="eyebrow">Book</p>
                        <h2><?= e($book['title']) ?></h2>
                        <p class="muted">by <?= e($book['author']) ?></p>
                        <?php if ($book['description']): ?>
                            <p><?= e($book['description']) ?></p>
                        <?php endif; ?>
                        <p class="availability"><?= (int) $book['available'] > 0 ? (int) $book['available'] . ' available' : 'Currently all borrowed' ?></p>
                        <?php if (is_logged_in() && current_user()['role'] === 'member' && (int) $book['available'] > 0): ?>
                            <form method="post" action="request_book.php">
                                <?= csrf_field() ?>
                                <input type="hidden" name="book_id" value="<?= (int) $book['id'] ?>">
                                <button class="button button-small" type="submit">Request this book</button>
                            </form>
                        <?php elseif (!is_logged_in()): ?>
                            <a class="text-link" href="login.php">Log in to request <span aria-hidden="true">→</span></a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="notice">No books matched your search. Try another title or author.</p>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
