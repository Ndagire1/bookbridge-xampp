<?php
// Registration creates member accounts; librarian access is assigned separately.
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$pageTitle = 'Create an account';
$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate the submitted form before storing a new account.
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($name === '' || strlen($name) > 100) {
        $error = 'Please enter your name (up to 100 characters).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Your password must be at least 8 characters long.';
    } else {
        $statement = db()->prepare('SELECT id FROM users WHERE email = ?');
        $statement->execute([$email]);
        if ($statement->fetch()) {
            $error = 'An account with that email already exists.';
        } else {
            // Never store the plain-text password in the database.
            $statement = db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            login_user((int) db()->lastInsertId(), $name, 'member');
            redirect('dashboard.php');
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<main class="auth-wrap">
    <section class="auth-card">
        <p class="eyebrow">Become a member</p>
        <h1>Create your account</h1>
        <p class="muted">Join BookBridge and start exploring.</p>
        <?php if ($error !== ''): ?><p class="alert" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form method="post" action="register.php" class="form-stack">
            <?= csrf_field() ?>
            <label for="name">Your name</label>
            <input id="name" name="name" type="text" maxlength="100" autocomplete="name" required value="<?= e($name) ?>">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" maxlength="190" autocomplete="email" required value="<?= e($email) ?>">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
            <p class="field-help">Use at least 8 characters.</p>
            <button class="button button-full" type="submit">Create account</button>
        </form>
        <p class="form-foot">Already a member? <a href="login.php">Log in</a></p>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
