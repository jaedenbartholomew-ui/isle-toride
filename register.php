<?php
/** register.php - create a customer account (passwords are hashed). */
$public = true;
require_once __DIR__ . '/includes/auth.php';
if (current_user()) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = post('full_name');
    $email = strtolower(post('email'));
    $pass  = $_POST['password'] ?? '';

    // Server-side validation (the JavaScript check can be bypassed, this cannot)
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100)         $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))               $errors[] = 'Please enter a valid email address.';
    if (strlen($pass) < 8 || !preg_match('/\d/', $pass))          $errors[] = 'Password must be at least 8 characters and contain a number.';
    if ($pass !== ($_POST['password2'] ?? ''))                    $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $check = db()->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'That email is already registered. Try logging in.';
        } else {
            $ins = db()->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
            $ins->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);   // never store the plain password
            flash('Account created! You can log in now.');
            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register';
$bodyClass = 'auth-page';
include __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap">
  <div class="auth-card reveal">
    <img src="images/logo.svg" alt="" width="64" height="64">
    <h1>Create your account</h1>
    <p class="muted">It takes less than a minute.</p>
    <?php foreach ($errors as $err): ?><div class="alert alert-error" role="alert"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post" novalidate data-validate>
      <?= csrf_field() ?>
      <div class="field">
        <label for="full_name">Full name</label>
        <input id="full_name" name="full_name" type="text" autocomplete="name" required minlength="2" value="<?= e($_POST['full_name'] ?? '') ?>">
        <small class="err"></small>
      </div>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>">
        <small class="err"></small>
      </div>
      <div class="field">
        <label for="password">Password <span class="muted">(8+ characters, include a number)</span></label>
        <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" data-strength>
        <div class="meter" aria-hidden="true"><span></span></div>
        <small class="err"></small>
      </div>
      <div class="field">
        <label for="password2">Confirm password</label>
        <input id="password2" name="password2" type="password" autocomplete="new-password" required data-match="password">
        <small class="err"></small>
      </div>
      <button class="btn btn-block" type="submit">Create Account</button>
    </form>
    <p class="muted center">Already registered? <a href="login.php">Log in</a></p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
