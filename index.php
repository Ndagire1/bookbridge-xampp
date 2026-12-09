<?php
// Load shared login and database helpers before building the home page.
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Welcome';
// Show a small selection of books on the home page.
$books = db()->query(
    'SELECT id, title, author, copies FROM books ORDER BY title LIMIT 6'
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">A little more wonder, one page at a time</p>
            <h1>Find your next<br><span>great read.</span></h1>
            <p class="hero-description">Explore the shelves, request the books you love, and keep track of your reading — all in one place.</p>
            <div class="actions">
                <a class="button" href="books.php">Explore the books</a>
                <?php if (!is_logged_in()): ?>
                    <a class="button button-outline" href="register.php">Join the library</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="sun"></div>
            <div class="book-stack">
                <div class="book book-one"><span>THE ART OF<br>SLOW LIVING</span></div>
                <div class="book book-two"><span>WILD<br>WORLDS</span></div>
                <div class="book book-three"><span>STORIES<br>TO KEEP</span></div>
            </div>
            <div class="plant">✳</div>
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <div>
                <p class="eyebrow">From our shelves</p>
                <h2>Books to get lost in</h2>
            </div>
            <a class="text-link" href="books.php">View all books <span aria-hidden="true">→</span></a>
        </div>
        <?php if ($books): ?>
            <div class="book-grid">
                <!-- Repeat this card once for every book returned by the query. -->
                <?php foreach ($books as $book): ?>
                    <article class="book-card">
                        <div class="cover cover-<?= (int) $book['id'] % 4 ?>">
                            <span><?= e(strtoupper($book['title'])) ?></span>
                        </div>
                        <h3><?= e($book['title']) ?></h3>
                        <p><?= e($book['author']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="notice">There are no books yet. Add a few using the setup guide.</p>
        <?php endif; ?>
    </section>

    <section class="steps">
        <div>
            <p class="eyebrow">How it works</p>
            <h2>Your next read is three steps away.</h2>
        </div>
        <div class="step"><span>01</span><h3>Discover</h3><p>Browse the library catalogue and find a book that speaks to you.</p></div>
        <div class="step"><span>02</span><h3>Request</h3><p>Sign in and send a borrowing request for the book you want.</p></div>
        <div class="step"><span>03</span><h3>Enjoy</h3><p>Check your dashboard to see when the librarian approves it.</p></div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
