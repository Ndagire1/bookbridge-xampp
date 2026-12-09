<?php
// Only librarians are allowed to review and update borrowing requests.
require_once __DIR__ . '/../includes/auth.php';
require_role('librarian');

$pdo = db();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check the requested action, then lock the row while deciding the outcome.
    verify_csrf();
    $requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
    $action = (string) ($_POST['action'] ?? '');
    if (!$requestId || !in_array($action, ['approve', 'reject'], true)) {
        $error = 'That request action was not valid.';
    } else {
        $pdo->beginTransaction();
        $statement = $pdo->prepare(
            'SELECT br.id, br.book_id, br.status, b.copies
             FROM borrow_requests br
             JOIN books b ON b.id = br.book_id
             WHERE br.id = ? FOR UPDATE'
        );
        $statement->execute([$requestId]);
        $request = $statement->fetch();

        if (!$request || $request['status'] !== 'pending') {
            $pdo->rollBack();
            $error = 'That request is no longer waiting for review.';
        } elseif ($action === 'approve') {
            $count = $pdo->prepare(
                'SELECT COUNT(*) FROM borrow_requests WHERE book_id = ? AND status = "approved"'
            );
            $count->execute([$request['book_id']]);
            if ((int) $count->fetchColumn() >= (int) $request['copies']) {
                $pdo->rollBack();
                $error = 'There are no copies available to approve this request.';
            } else {
                $update = $pdo->prepare('UPDATE borrow_requests SET status = "approved", reviewed_at = NOW() WHERE id = ?');
                $update->execute([$requestId]);
                $pdo->commit();
            }
        } else {
            $update = $pdo->prepare('UPDATE borrow_requests SET status = "rejected", reviewed_at = NOW() WHERE id = ?');
            $update->execute([$requestId]);
            $pdo->commit();
        }
    }
}

$pageTitle = 'Review requests';
// Load request details together with the member and book names for display.
$requests = $pdo->query(
    'SELECT br.id, br.status, br.requested_at, u.name AS member_name, u.email,
            b.title, b.author
     FROM borrow_requests br
     JOIN users u ON u.id = br.user_id
     JOIN books b ON b.id = br.book_id
     ORDER BY (br.status = "pending") DESC, br.requested_at DESC'
)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<main class="page-wrap">
    <div class="page-heading">
        <p class="eyebrow">Librarian workspace</p>
        <h1>Book requests</h1>
        <p>Approve requests when a copy is available, or reject them when it isn’t.</p>
    </div>
    <?php if ($error !== ''): ?><p class="alert" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?php if ($requests): ?>
        <div class="request-list">
            <?php foreach ($requests as $request): ?>
                <article class="request-row librarian-row">
                    <div>
                        <p class="eyebrow"><?= e($request['member_name']) ?> · <?= e($request['email']) ?></p>
                        <h2><?= e($request['title']) ?></h2>
                        <p class="muted">by <?= e($request['author']) ?> · Requested <?= e(date('M j, Y', strtotime($request['requested_at']))) ?></p>
                    </div>
                    <div class="request-actions">
                        <span class="status status-<?= e($request['status']) ?>"><?= e(ucfirst($request['status'])) ?></span>
                        <?php if ($request['status'] === 'pending'): ?>
                            <form method="post" action="requests.php">
                                <?= csrf_field() ?>
                                <input type="hidden" name="request_id" value="<?= (int) $request['id'] ?>">
                                <button class="button button-small" name="action" value="approve" type="submit">Approve</button>
                                <button class="button button-small button-danger" name="action" value="reject" type="submit">Reject</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state"><p>No book requests yet.</p></div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
