<?php
/** login.php - sign in. Visitors are redirected here from every other page. */
$public = true;
require_once __DIR__ . '/includes/auth.php';
if (current_user()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(post('email'));
    $pass  = $_POST['password'] ?? '';

    // Prepared statement: the email is never glued into the SQL text
    $stmt = db()->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if ($u && password_verify($pass, $u['password_hash'])) {
        session_regenerate_id(true);               // stops session fixation
        $_SESSION['user'] = ['id' => (int)$u['id'], 'full_name' => $u['full_name'], 'email' => $u['email'], 'role' => $u['role']];
        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect email or password.';       // same message for both cases (no user enumeration)
}

$pageTitle = 'Log In';
$bodyClass = 'auth-page';
include __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap">
  <div class="auth-card reveal">
    <img src="images/logo.svg" alt="" width="64" height="64">
    <h1>Welcome back</h1>
    <p class="muted">Log in to book rides and manage your trips.</p>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" novalidate data-validate>
      <?= csrf_field() ?>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>">
        <small class="err"></small>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <small class="err"></small>
      </div>
      <button class="btn btn-block" type="submit">Log In</button>
    </form>
    <p class="muted center">New here? <a href="register.php">Create an account</a></p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
