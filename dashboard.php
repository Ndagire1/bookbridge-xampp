<?php
// A signed-in user's role determines which dashboard content they can see.
require_once __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$pageTitle = 'My dashboard';

if ($user['role'] === 'librarian') {
    // Count pending and approved requests for the librarian overview.
    $counts = db()->query(
        'SELECT
            SUM(status = "pending") AS pending,
            SUM(status = "approved") AS approved
         FROM borrow_requests'
    )->fetch();
    require __DIR__ . '/includes/header.php';
    ?>
    <main class="page-wrap">
        <div class="page-heading">
            <p class="eyebrow">Librarian workspace</p>
            <h1>Hello, <?= e($user['name']) ?>.</h1>
            <p>Review member requests and keep the catalogue moving.</p>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><span>Waiting for review</span><strong><?= (int) ($counts['pending'] ?? 0) ?></strong></div>
            <div class="stat-card"><span>Approved requests</span><strong><?= (int) ($counts['approved'] ?? 0) ?></strong></div>
        </div>
        <a class="button" href="librarian/requests.php">Review book requests</a>
    </main>
    <?php
} else {
    // Members see only their own requests and each request's current status.
    $statement = db()->prepare(
        'SELECT br.id, br.status, br.requested_at, b.title, b.author
         FROM borrow_requests br
         JOIN books b ON b.id = br.book_id
         WHERE br.user_id = ?
         ORDER BY br.requested_at DESC'
    );
    $statement->execute([$user['id']]);
    $requests = $statement->fetchAll();
    require __DIR__ . '/includes/header.php';
    ?>
    <main class="page-wrap">
        <div class="page-heading">
            <p class="eyebrow">Your reading corner</p>
            <h1>Hello, <?= e($user['name']) ?>.</h1>
            <p>Here you can follow the progress of your book requests.</p>
        </div>
        <div class="section-heading dashboard-heading">
            <h2>Your requests</h2>
            <a class="button button-small" href="books.php">Find a book</a>
        </div>
        <?php if ($requests): ?>
            <div class="request-list">
                <?php foreach ($requests as $request): ?>
                    <article class="request-row">
                        <div>
                            <h3><?= e($request['title']) ?></h3>
                            <p class="muted">by <?= e($request['author']) ?> · Requested <?= e(date('M j, Y', strtotime($request['requested_at']))) ?></p>
                        </div>
                        <span class="status status-<?= e($request['status']) ?>"><?= e(ucfirst($request['status'])) ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><p>You haven’t requested a book yet.</p><a class="text-link" href="books.php">Explore the catalogue →</a></div>
        <?php endif; ?>
    </main>
    <?php
}
require __DIR__ . '/includes/footer.php';
