<?php
/** about.php - company story, values and team. */
$pageTitle  = 'About Us';
$activePage = 'about';
include __DIR__ . '/includes/header.php';
$team = [['Dave M.', 'Founder & Head Driver', 'Started with one car in 2010.'],
         ['Selena J.', 'Dispatch Manager', 'Keeps every pick-up on time.'],
         ['Kareem B.', 'Tour Guide', 'Knows every waterfall on the island.']];
?>
<section class="page-hero"><div class="container"><h1>About Us</h1><p>A family taxi company with island roots.</p></div></section>

<section class="section container two-col">
  <div class="reveal">
    <p class="eyebrow">Our story</p>
    <h2>From One Car to Twenty-Five</h2>
    <p>Isle Ride Taxi began in 2010 with a single yellow car and a promise: <em>be on time, be kind and charge a fair price.</em> Today our team of 25 licensed drivers serves thousands of visitors and residents every year.</p>
    <p>We are a small business that treats every passenger like a neighbour, and that is why so many of our customers come back year after year.</p>
  </div>
  <div class="about-art reveal" role="img" aria-label="Illustration of a yellow taxi on a coastal road"><img src="images/hero1.svg" alt="Yellow taxi driving along the coast"></div>
</section>

<section class="section section-tint">
  <div class="container">
    <header class="section-head reveal"><p class="eyebrow">What we stand for</p><h2>Our Values</h2></header>
    <div class="services">
      <article class="service reveal"><div class="icon" aria-hidden="true">&#128339;</div><h3>Punctual</h3><p>We track flights and traffic so we are there when we say we will be.</p></article>
      <article class="service reveal"><div class="icon" aria-hidden="true">&#128737;</div><h3>Safe</h3><p>Licensed, insured and regularly inspected vehicles with vetted drivers.</p></article>
      <article class="service reveal"><div class="icon" aria-hidden="true">&#128178;</div><h3>Fair</h3><p>Fixed, transparent prices agreed before you ride. No hidden extras.</p></article>
    </div>
  </div>
</section>

<section class="section container">
  <header class="section-head reveal"><p class="eyebrow">Meet the team</p><h2>The People Behind the Wheel</h2></header>
  <div class="team">
    <?php foreach ($team as [$n, $role, $bio]): ?>
    <article class="member reveal">
      <div class="avatar big" aria-hidden="true"><?= e(mb_substr($n, 0, 1)) ?></div>
      <h3><?= e($n) ?></h3><p class="role"><?= e($role) ?></p><p><?= e($bio) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
