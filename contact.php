<?php
/** contact.php - contact form. Messages are saved in the `messages` table for the admin. */
$pageTitle  = 'Contact Us';
$activePage = 'contact';
include __DIR__ . '/includes/header.php';

$errors = [];
$old = ['name' => $user['full_name'], 'email' => $user['email'], 'subject' => '', 'body' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = ['name' => post('name'), 'email' => post('email'), 'subject' => post('subject'), 'body' => post('body')];

    if (mb_strlen($old['name']) < 2)                         $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))   $errors[] = 'Please enter a valid email address.';
    if (mb_strlen($old['subject']) < 3)                      $errors[] = 'Please enter a subject.';
    if (mb_strlen($old['body']) < 10)                        $errors[] = 'Your message should be at least 10 characters.';
    if (mb_strlen($old['body']) > 2000)                      $errors[] = 'Your message is too long (2000 characters max).';

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO messages (name, email, subject, body) VALUES (?, ?, ?, ?)');
        $stmt->execute([$old['name'], $old['email'], $old['subject'], $old['body']]);
        flash('Thank you! Your message has been sent. We will reply soon.');
        header('Location: contact.php');
        exit;
    }
}
?>
<section class="page-hero"><div class="container"><h1>Contact Us</h1><p>Questions, quotes or special requests? We are here 24/7.</p></div></section>

<section class="section container contact-grid">
  <div class="reveal">
    <h2>Send us a message</h2>
    <?php foreach ($errors as $err): ?><div class="alert alert-error" role="alert"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post" novalidate data-validate>
      <?= csrf_field() ?>
      <div class="row">
        <div class="field"><label for="name">Your name</label><input id="name" name="name" required minlength="2" value="<?= e($old['name']) ?>"><small class="err"></small></div>
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" required value="<?= e($old['email']) ?>"><small class="err"></small></div>
      </div>
      <div class="field"><label for="subject">Subject</label><input id="subject" name="subject" required minlength="3" value="<?= e($old['subject']) ?>"><small class="err"></small></div>
      <div class="field">
        <label for="body">Message</label>
        <textarea id="body" name="body" rows="6" required minlength="10" maxlength="2000" data-counter="counter"><?= e($old['body']) ?></textarea>
        <small class="counter-wrap"><span id="counter">0</span>/2000</small>
        <small class="err"></small>
      </div>
      <button class="btn" type="submit">Send Message</button>
    </form>
  </div>

  <aside class="contact-info reveal" aria-label="Contact details">
    <h2>Find us</h2>
    <ul>
      <li><span aria-hidden="true">&#128205;</span><div><strong>Office</strong><br><?= e(SITE_ADDRESS) ?></div></li>
      <li><span aria-hidden="true">&#9742;</span><div><strong>Phone</strong><br><a href="tel:<?= e(preg_replace('/[^+\d]/', '', SITE_PHONE)) ?>"><?= e(SITE_PHONE) ?></a></div></li>
      <li><span aria-hidden="true">&#9993;</span><div><strong>Email</strong><br><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></div></li>
      <li><span aria-hidden="true">&#128172;</span><div><strong>WhatsApp</strong><br><a href="https://wa.me/15550102468" target="_blank" rel="noopener">Chat with a dispatcher</a></div></li>
    </ul>
    <iframe title="Map of St. George's" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=-61.78%2C12.03%2C-61.72%2C12.07&amp;layer=mapnik"></iframe>
  </aside>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
