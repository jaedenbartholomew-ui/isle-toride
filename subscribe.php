<?php
/** subscribe.php - handles the footer newsletter form. */
require_once __DIR__ . '/includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(post('email'));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('Please enter a valid email to subscribe.', 'error');
    } else {
        // INSERT ... only if the address is new (UNIQUE column would otherwise raise an error)
        $s = db()->prepare('SELECT id FROM subscribers WHERE email = ?');
        $s->execute([$email]);
        if (!$s->fetch()) {
            db()->prepare('INSERT INTO subscribers (email) VALUES (?)')->execute([$email]);
        }
        flash('Thanks for subscribing!');
    }
}
// Go back to the page the visitor came from (same site only)
$back = 'index.php';
$ref = $_SERVER['HTTP_REFERER'] ?? '';
if ($ref && parse_url($ref, PHP_URL_HOST) === ($_SERVER['HTTP_HOST'] ?? '')) { $back = $ref; }
header('Location: ' . $back);
exit;
