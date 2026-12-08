<?php
/**
 * bookings.php - FULL CRUD for a customer's own bookings.
 *   Create : ?action=new        (form -> INSERT)
 *   Read   : (no action)        (list  -> SELECT)
 *   Update : ?action=edit&id=N  (form -> UPDATE)
 *   Delete : POST action=delete (-> DELETE)
 * Every query includes user_id so users can only touch their OWN bookings.
 */
$pageTitle  = 'My Bookings';
$activePage = 'bookings';
include __DIR__ . '/includes/header.php';

$uid    = $user['id'];
$action = $_GET['action'] ?? 'list';
$rides  = db()->query('SELECT id, name, price_usd FROM rides ORDER BY category DESC, name')->fetchAll();
$rideIds = array_column($rides, 'id');
$errors = [];

// ---------- DELETE ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('do') === 'delete') {
    csrf_check();
    $stmt = db()->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
    $stmt->execute([(int)post('id'), $uid]);
    flash('Booking deleted.');
    header('Location: bookings.php');
    exit;
}

// ---------- CREATE / UPDATE ----------
$booking = ['id' => 0, 'ride_id' => (int)($_GET['ride'] ?? 0), 'pickup' => $_GET['pickup'] ?? '', 'dropoff' => $_GET['dropoff'] ?? '',
            'pickup_at' => '', 'passengers' => 1, 'notes' => ''];

if ($action === 'edit') {
    $stmt = db()->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ?');
    $stmt->execute([(int)($_GET['id'] ?? 0), $uid]);
    $found = $stmt->fetch();
    if (!$found) { flash('Booking not found.', 'error'); header('Location: bookings.php'); exit; }
    $booking = $found;
    $booking['pickup_at'] = date('Y-m-d\TH:i', strtotime($found['pickup_at']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('do') === 'save') {
    csrf_check();
    $booking = ['id' => (int)post('id'), 'ride_id' => (int)post('ride_id'), 'pickup' => post('pickup'), 'dropoff' => post('dropoff'),
                'pickup_at' => post('pickup_at'), 'passengers' => (int)post('passengers'), 'notes' => post('notes')];
    $action = $booking['id'] ? 'edit' : 'new';

    $when = strtotime($booking['pickup_at']);
    if (!in_array($booking['ride_id'], array_map('intval', $rideIds), true)) $errors[] = 'Please choose a ride.';
    if (mb_strlen($booking['pickup']) < 3)   $errors[] = 'Please enter a pick-up location.';
    if (mb_strlen($booking['dropoff']) < 3)  $errors[] = 'Please enter a drop-off location.';
    if (!$when)                               $errors[] = 'Please choose a valid pick-up date and time.';
    elseif ($when < time())                   $errors[] = 'Pick-up time must be in the future.';
    if ($booking['passengers'] < 1 || $booking['passengers'] > 8) $errors[] = 'Passengers must be between 1 and 8.';
    if (mb_strlen($booking['notes']) > 255)  $errors[] = 'Notes are too long (255 characters max).';

    if (!$errors) {
        $dt = date('Y-m-d H:i:s', $when);
        if ($booking['id']) {
            $sql = 'UPDATE bookings SET ride_id=?, pickup=?, dropoff=?, pickup_at=?, passengers=?, notes=? WHERE id=? AND user_id=?';
            db()->prepare($sql)->execute([$booking['ride_id'], $booking['pickup'], $booking['dropoff'], $dt, $booking['passengers'], $booking['notes'], $booking['id'], $uid]);
            flash('Booking updated.');
        } else {
            $sql = 'INSERT INTO bookings (user_id, ride_id, pickup, dropoff, pickup_at, passengers, notes) VALUES (?,?,?,?,?,?,?)';
            db()->prepare($sql)->execute([$uid, $booking['ride_id'], $booking['pickup'], $booking['dropoff'], $dt, $booking['passengers'], $booking['notes']]);
            flash('Booking received! We will confirm it shortly.');
        }
        header('Location: bookings.php');
        exit;
    }
}

// ---------- READ ----------
$list = [];
if ($action === 'list') {
    $stmt = db()->prepare('SELECT b.*, r.name AS ride_name, r.price_usd FROM bookings b JOIN rides r ON r.id = b.ride_id WHERE b.user_id = ? ORDER BY b.pickup_at DESC');
    $stmt->execute([$uid]);
    $list = $stmt->fetchAll();
}
?>
<section class="page-hero"><div class="container"><h1><?= $action === 'list' ? 'My Bookings' : ($action === 'edit' ? 'Edit Booking' : 'Book a Ride') ?></h1><p>Manage your upcoming and past trips.</p></div></section>

<section class="section container">
<?php if ($action === 'list'): ?>
  <div class="toolbar">
    <label for="filter" class="sr-only">Filter bookings</label>
    <input id="filter" type="search" placeholder="Filter by place or ride..." data-filter="#bookings-table tbody tr">
    <a class="btn" href="bookings.php?action=new">+ New Booking</a>
  </div>

  <?php if (!$list): ?>
    <div class="empty reveal"><p>You have no bookings yet.</p><a class="btn" href="bookings.php?action=new">Book your first ride</a></div>
  <?php else: ?>
  <div class="table-wrap">
    <table id="bookings-table">
      <thead><tr><th>Ride</th><th>Route</th><th>Pick-up</th><th>Guests</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
      <tbody>
      <?php foreach ($list as $b): ?>
        <tr>
          <td data-label="Ride"><strong><?= e($b['ride_name']) ?></strong><br><small>from $<?= number_format((float)$b['price_usd'], 0) ?></small></td>
          <td data-label="Route"><?= e($b['pickup']) ?> &rarr; <?= e($b['dropoff']) ?></td>
          <td data-label="Pick-up"><?= e(date('D j M Y, g:i a', strtotime($b['pickup_at']))) ?></td>
          <td data-label="Guests"><?= (int)$b['passengers'] ?></td>
          <td data-label="Status"><span class="badge badge-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span></td>
          <td class="actions">
            <a class="btn btn-small btn-outline" href="bookings.php?action=edit&amp;id=<?= (int)$b['id'] ?>" data-tip="Edit this booking">Edit</a>
            <form method="post" data-confirm="Delete this booking? This cannot be undone.">
              <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
              <button class="btn btn-small btn-danger" type="submit" data-tip="Delete this booking">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

<?php else: ?>
  <div class="form-card reveal">
    <?php foreach ($errors as $err): ?><div class="alert alert-error" role="alert"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post" novalidate data-validate>
      <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">
      <div class="field">
        <label for="ride_id">Ride or tour</label>
        <select id="ride_id" name="ride_id" required>
          <option value="">Choose...</option>
          <?php foreach ($rides as $r): ?>
            <option value="<?= (int)$r['id'] ?>" data-price="<?= e((string)$r['price_usd']) ?>" <?= (int)$booking['ride_id'] === (int)$r['id'] ? 'selected' : '' ?>><?= e($r['name']) ?> - from $<?= number_format((float)$r['price_usd'], 0) ?></option>
          <?php endforeach; ?>
        </select><small class="err"></small>
      </div>
      <div class="row">
        <div class="field"><label for="pickup">Pick-up location</label><input id="pickup" name="pickup" required minlength="3" value="<?= e($booking['pickup']) ?>"><small class="err"></small></div>
        <div class="field"><label for="dropoff">Drop-off location</label><input id="dropoff" name="dropoff" required minlength="3" value="<?= e($booking['dropoff']) ?>"><small class="err"></small></div>
      </div>
      <div class="row">
        <div class="field"><label for="pickup_at">Pick-up date &amp; time</label><input id="pickup_at" name="pickup_at" type="datetime-local" required data-future value="<?= e($booking['pickup_at']) ?>"><small class="err"></small></div>
        <div class="field"><label for="passengers">Passengers</label><input id="passengers" name="passengers" type="number" min="1" max="8" required value="<?= (int)$booking['passengers'] ?>"><small class="err"></small></div>
      </div>
      <div class="field"><label for="notes">Notes <span class="muted">(flight number, luggage, child seat...)</span></label><textarea id="notes" name="notes" rows="3" maxlength="255"><?= e($booking['notes']) ?></textarea></div>

      <p class="estimate" aria-live="polite">Estimated price: <strong id="estimate">choose a ride</strong> <small>(an extra $5 per passenger above 4)</small></p>
      <div class="form-actions">
        <button class="btn" type="submit"><?= $booking['id'] ? 'Save Changes' : 'Confirm Booking' ?></button>
        <a class="btn btn-outline" href="bookings.php">Cancel</a>
      </div>
    </form>
  </div>
<?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
