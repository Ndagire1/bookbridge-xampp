<?php
// Load session and database helpers needed to authenticate this visitor.
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$pageTitle = 'Log in';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Find the account by email, then compare the submitted password securely.
    verify_csrf();
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $statement = db()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ?');
    $statement->execute([$email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $error = 'The email or password was not correct.';
    } else {
        // Update old password hashes automatically when PHP's recommended hash changes.
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $update = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $update->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
        login_user((int) $user['id'], $user['name'], $user['role']);
        redirect('dashboard.php');
    }
}

require __DIR__ . '/includes/header.php';
?>
<main class="auth-wrap">
    <section class="auth-card">
        <p class="eyebrow">Welcome back</p>
        <h1>Log in to BookBridge</h1>
        <p class="muted">Your next great read is waiting.</p>
        <?php if ($error !== ''): ?><p class="alert" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form method="post" action="login.php" class="form-stack">
            <?= csrf_field() ?>
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($email) ?>">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button class="button button-full" type="submit">Log in</button>
        </form>
        <p class="form-foot">New to the library? <a href="register.php">Create an account</a></p>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
