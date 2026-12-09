<?php
// Shared page title, navigation, and one-time status message for all pages.
$pageTitle = $pageTitle ?? 'BookBridge';
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | BookBridge</title>
    <link rel="stylesheet" href="<?= str_contains($_SERVER['SCRIPT_NAME'], '/librarian/') ? '../assets/style.css' : 'assets/style.css' ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= str_contains($_SERVER['SCRIPT_NAME'], '/librarian/') ? '../index.php' : 'index.php' ?>">
        <span class="brand-mark" aria-hidden="true">b</span><span>book<span class="brand-light">bridge</span></span>
    </a>
    <nav class="main-nav" aria-label="Main navigation">
        <a href="<?= str_contains($_SERVER['SCRIPT_NAME'], '/librarian/') ? '../books.php' : 'books.php' ?>">Browse books</a>
        <?php if (is_logged_in()): ?>
            <a href="<?= str_contains($_SERVER['SCRIPT_NAME'], '/librarian/') ? '../dashboard.php' : 'dashboard.php' ?>">Dashboard</a>
            <form class="nav-logout" method="post" action="<?= str_contains($_SERVER['SCRIPT_NAME'], '/librarian/') ? '../logout.php' : 'logout.php' ?>">
                <?= csrf_field() ?><button type="submit" class="nav-link">Log out</button>
            </form>
        <?php else: ?>
            <a href="<?= str_contains($_SERVER['SCRIPT_NAME'], '/librarian/') ? '../login.php' : 'login.php' ?>">Log in</a>
            <a class="nav-join" href="<?= str_contains($_SERVER['SCRIPT_NAME'], '/librarian/') ? '../register.php' : 'register.php' ?>">Join us</a>
        <?php endif; ?>
    </nav>
</header>
<?php if ($notice !== ''): ?><div class="notice-bar" role="status"><?= e($notice) ?></div><?php endif; ?>
