<?php
/** services.php - all rides and tours, read from the database (the "R" in CRUD). */
$pageTitle  = 'Rides & Tours';
$activePage = 'rides';
include __DIR__ . '/includes/header.php';

$stmt = db()->prepare('SELECT id, name, description, duration, price_usd, theme FROM rides WHERE category = ? ORDER BY price_usd');
$groups = [];
foreach (['transfer' => 'Taxi Transfers', 'tour' => 'Island Tours'] as $cat => $label) {
    $stmt->execute([$cat]);
    $groups[$cat] = ['label' => $label, 'rides' => $stmt->fetchAll()];
}
?>
<section class="page-hero"><div class="container"><h1>Rides &amp; Tours</h1><p>Fixed prices in US dollars. Pay the driver on the day.</p></div></section>

<?php foreach ($groups as $cat => $g): ?>
<section class="section container" id="<?= $cat === 'tour' ? 'tours' : 'transfers' ?>">
  <header class="section-head reveal"><p class="eyebrow"><?= $cat === 'tour' ? 'Sightseeing' : 'Point to point' ?></p><h2><?= e($g['label']) ?></h2></header>
  <div class="cards">
    <?php foreach ($g['rides'] as $r): ?>
    <article class="card reveal">
      <?php $ph = ride_photo($r['name']); ?>
        <div class="card-img theme-<?= (int)$r['theme'] ?><?= $ph ? ' has-photo' : '' ?>">
          <?php if ($ph): ?><img src="images/<?= e($ph[0]) ?>" alt="<?= e($ph[1]) ?>" loading="lazy" style="object-position:<?= e($ph[2]) ?>"><?php endif; ?></div>
      <div class="card-body">
        <h3><?= e($r['name']) ?></h3>
        <p class="meta">&#128339; <?= e($r['duration']) ?></p>
        <p class="desc"><?= e($r['description']) ?></p>
        <div class="card-foot">
          <p class="price"><small>From</small> $<?= number_format((float)$r['price_usd'], 0) ?></p>
          <a class="btn btn-small" href="bookings.php?action=new&amp;ride=<?= (int)$r['id'] ?>">Book</a>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endforeach; ?>

<section class="section container">
  <header class="section-head reveal"><h2>Frequently Asked Questions</h2></header>
  <div class="faq">
    <details><summary>How do I pay?</summary><p>Pay your driver in cash (USD or local currency) at the end of the ride. Cards are accepted on request.</p></details>
    <details><summary>Can I change or cancel a booking?</summary><p>Yes. Open <a href="bookings.php">My Bookings</a> to edit the details or cancel up to 2 hours before pick-up.</p></details>
    <details><summary>Do you track flight delays?</summary><p>Yes. Add your flight number in the notes and your driver will adjust to your arrival time.</p></details>
    <details><summary>How many passengers fit?</summary><p>Our cars seat up to 4 and our mini vans seat up to 8. Choose the number of passengers when booking.</p></details>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
