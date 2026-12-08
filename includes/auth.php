<?php
/**
 * auth.php - sessions, login guard, CSRF protection and output escaping.
 * Included at the top of every page through header.php.
 */
require_once __DIR__ . '/db.php';

ob_start();

// Safer session cookie settings
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    // Cookie is HTTPS-only when the site is served over SSL (Render sets X-Forwarded-Proto)
    'secure'   => !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
    'httponly' => true,                        // JavaScript cannot read the cookie
    'samesite' => 'Lax',
]);
session_start();

/** Escape text before printing it in HTML (prevents XSS). */
function e(?string $text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Currently logged-in user (array) or null. */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Send visitors to the login page unless they are logged in. */
function require_login(): void
{
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

/** Only administrators may continue. */
function require_admin(): void
{
    require_login();
    if (current_user()['role'] !== 'admin') {
        http_response_code(403);
        exit('Access denied.');
    }
}

/** CSRF token: a secret stored in the session and echoed in every form. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Stop the request when a POST does not carry the right token. */
function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Invalid form token. Please go back and try again.');
    }
}

/** One-time messages shown after a redirect ("Booking saved!"). */
function flash(?string $message = null, string $type = 'success'): ?array
{
    if ($message !== null) {
        $_SESSION['flash'] = ['msg' => $message, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/** Trimmed POST value. */
function post(string $key): string
{
    return trim((string)($_POST[$key] ?? ''));
}
