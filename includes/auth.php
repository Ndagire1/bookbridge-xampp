<?php
// Shared session, login, permission, output-escaping, and form-protection helpers.
require_once __DIR__ . '/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

function e($value): string
{
    // Escape text before placing it into HTML to prevent it being treated as markup.
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']);
}

function current_user(): ?array
{
    return is_logged_in() ? $_SESSION['user'] : null;
}

function login_user(int $id, string $name, string $role): void
{
    // Change the session ID after login to protect the signed-in session.
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $id, 'name' => $name, 'role' => $role];
}

function redirect(string $path): void
{
    if (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/librarian/')) {
        $path = '../' . $path;
    }
    header('Location: ' . $path);
    exit;
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_role(string $role): void
{
    require_login();
    if (current_user()['role'] !== $role) {
        http_response_code(403);
        exit('You do not have permission to view this page.');
    }
}

function csrf_token(): string
{
    // Reuse a random token in forms so the server can reject forged submissions.
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $submitted = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals(csrf_token(), $submitted)) {
        http_response_code(419);
        exit('Your form session expired. Go back, refresh the page, and try again.');
    }
}
