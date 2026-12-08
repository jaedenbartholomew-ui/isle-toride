<?php
/** admin.php - administrator dashboard: read/delete contact messages, update booking status. */
$pageTitle  = 'Admin';
$activePage = 'admin';
require_once __DIR__ . '/includes/auth.php';
require_admin();                       // customers get "Access denied"

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $do = post('do'); $id = (int)post('id');
    if ($do === 'read')        db()->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([$id]);
    elseif ($do === 'del_msg') db()->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
    elseif ($do === 'status' && in_array(post('status'), ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
        db()->prepare('UPDATE bookings SET status = ? WHERE id = ?')->execute([post('status'), $id]);
    }
    flash('Saved.');
    header('Location: admin.php');
    exit;
}
include __DIR__ . '/includes/header.php';

$messages = db()->query('SELECT * FROM messages ORDER BY is_read, created_at DESC')->fetchAll();
$bookings = db()->query('SELECT b.*, u.full_name, r.name AS ride_name FROM bookings b JOIN users u ON u.id=b.user_id JOIN rides r ON r.id=b.ride_id ORDER BY b.pickup_at DESC')->fetchAll();
$subs = (int)db()->query('SELECT COUNT(*) FROM subscribers')->fetchColumn();
$users = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
?>
<section class="page-hero"><div class="container"><h1>Admin Dashboard</h1><p>Messages, bookings and sign-ups.</p></div></section>
<section class="section container">
  <ul class="stats stats-row">
    <li><strong><?= count($messages) ?></strong><span>Messages</span></li>
    <li><strong><?= count($bookings) ?></strong><span>Bookings</span></li>
    <li><strong><?= $users ?></strong><span>Users</span></li>
    <li><strong><?= $subs ?></strong><span>Subscribers</span></li>
  </ul>

  <h2>Contact messages</h2>
  <?php if (!$messages): ?><p class="muted">No messages yet.</p><?php endif; ?>
  <div class="msg-list">
  <?php foreach ($messages as $m): ?>
    <article class="msg <?= $m['is_read'] ? '' : 'unread' ?>">
      <header><strong><?= e($m['subject']) ?></strong><small><?= e($m['name']) ?> &lt;<?= e($m['email']) ?>&gt; &middot; <?= e($m['created_at']) ?></small></header>
      <p><?= nl2br(e($m['body'])) ?></p>
      <div class="actions">
        <?php if (!$m['is_read']): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="read"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-small btn-outline">Mark read</button></form>
        <?php endif; ?>
        <form method="post" data-confirm="Delete this message?"><?= csrf_field() ?><input type="hidden" name="do" value="del_msg"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-small btn-danger">Delete</button></form>
      </div>
    </article>
  <?php endforeach; ?>
  </div>

  <h2>All bookings</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Customer</th><th>Ride</th><th>Route</th><th>Pick-up</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($bookings as $b): ?>
        <tr>
          <td data-label="Customer"><?= e($b['full_name']) ?></td>
          <td data-label="Ride"><?= e($b['ride_name']) ?></td>
          <td data-label="Route"><?= e($b['pickup']) ?> &rarr; <?= e($b['dropoff']) ?></td>
          <td data-label="Pick-up"><?= e(date('j M Y, g:i a', strtotime($b['pickup_at']))) ?></td>
          <td data-label="Status">
            <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="do" value="status"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
              <label class="sr-only" for="st<?= (int)$b['id'] ?>">Status</label>
              <select id="st<?= (int)$b['id'] ?>" name="status" data-autosubmit>
                <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $b['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
              </select><noscript><button class="btn btn-small">Save</button></noscript>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
