<?php
/** index.php - Home page: hero slider, welcome, popular rides, services, testimonials. */
$pageTitle  = 'Home';
$activePage = 'home';
include __DIR__ . '/includes/header.php';

// Eight popular rides pulled from the database
$rides = db()->query('SELECT id, name, category, description, duration, price_usd, theme FROM rides ORDER BY id LIMIT 8')->fetchAll();

$testimonials = [
    ['Marcus T.',   'Visitor from Toronto', 'Driver was waiting at arrivals with my name on a sign. Clean car, cold AC and he told us all about the island on the way.'],
    ['Priya S.',    'Visitor from London',  'We booked the highlights tour and it was the best day of our trip. Flexible, friendly and never rushed.'],
    ['Daniel R.',   'Local customer',       'I use Isle Ride for late nights out. Always on time and I always feel safe getting home.'],
    ['Aisha K.',    'Visitor from New York','Easy online booking and the price was exactly what was quoted. No surprises. Highly recommend.'],
];
?>
<!-- ============ HERO SLIDER ============ -->
<section class="hero" aria-roledescription="carousel" aria-label="Featured highlights">
  <div class="slides">
    <article class="slide active" style="background-image:url('images/beach-swings.jpg'); background-position:50% 45%" aria-roledescription="slide" aria-label="1 of 3">
      <div class="container slide-copy">
        <p class="rating">&#9733; 4.9 / 5 &middot; 700+ happy riders</p>
        <h1>Ride the Island in Comfort</h1>
        <p>Friendly local drivers, spotless air-conditioned cars and fair fixed prices.</p>
        <a class="btn" href="bookings.php?action=new">Book a Ride</a>
      </div>
    </article>
    <article class="slide" style="background-image:url('images/airport-sunset.jpg'); background-position:50% 62%" aria-roledescription="slide" aria-label="2 of 3">
      <div class="container slide-copy">
        <p class="rating">&#9733; Meet &amp; greet at the airport</p>
        <h1>Your Holiday Starts at Arrivals</h1>
        <p>We track your flight so your driver is always there when you land.</p>
        <a class="btn" href="services.php#transfers">See Transfers</a>
      </div>
    </article>
    <article class="slide" style="background-image:url('images/pitons-coast.jpg'); background-position:50% 30%" aria-roledescription="slide" aria-label="3 of 3">
      <div class="container slide-copy">
        <p class="rating">&#9733; Day tours from $70</p>
        <h1>Discover the Most Beautiful Spots</h1>
        <p>Waterfalls, beaches and sunsets, with a driver who knows every shortcut.</p>
        <a class="btn" href="services.php#tours">Explore Tours</a>
      </div>
    </article>
  </div>
  <button class="hero-nav prev" aria-label="Previous slide" data-tip="Previous">&#10094;</button>
  <button class="hero-nav next" aria-label="Next slide" data-tip="Next">&#10095;</button>
  <div class="dots" role="tablist" aria-label="Choose slide"></div>
</section>

<!-- ============ QUICK BOOKING STRIP ============ -->
<section class="container quick-book reveal" aria-label="Quick booking">
  <form action="bookings.php" method="get">
    <input type="hidden" name="action" value="new">
    <div class="field"><label for="q-pickup">Pick-up</label><input id="q-pickup" name="pickup" type="text" placeholder="Airport, hotel, address"></div>
    <div class="field"><label for="q-drop">Drop-off</label><input id="q-drop" name="dropoff" type="text" placeholder="Where to?"></div>
    <button class="btn" type="submit">Get a Ride</button>
  </form>
</section>

<!-- ============ WELCOME ============ -->
<section class="section container welcome">
  <div class="welcome-copy reveal">
    <p class="eyebrow">Welcome to Isle Ride Taxi</p>
    <h2>Getting Around the Island Like Never Before</h2>
    <p>We are a family-run taxi company with more than 15 years of experience. Whether you need a quick ride into town, an airport pick-up or a full-day tour, our licensed drivers will get you there safely and on time.</p>
    <p>Every driver is a local who loves sharing the best beaches, the tastiest roadside food and the stories behind the sights.</p>
    <a class="btn btn-outline" href="about.php">Learn More About Us</a>
  </div>
  <ul class="stats reveal">
    <li><strong data-count="15">0</strong><span>Years of service</span></li>
    <li><strong data-count="12000">0</strong><span>Rides completed</span></li>
    <li><strong data-count="25">0</strong><span>Local drivers</span></li>
    <li><strong data-count="24">0</strong><span>Hours a day (24/7)</span></li>
  </ul>
</section>

<!-- ============ POPULAR RIDES ============ -->
<section class="section section-tint">
  <div class="container">
    <header class="section-head reveal">
      <p class="eyebrow">Our Most Popular</p>
      <h2>Popular Rides &amp; Tours</h2>
    </header>
    <div class="cards">
      <?php foreach ($rides as $r): ?>
      <article class="card reveal">
        <?php $ph = ride_photo($r['name']); ?>
        <div class="card-img theme-<?= (int)$r['theme'] ?><?= $ph ? ' has-photo' : '' ?>">
          <?php if ($ph): ?><img src="images/<?= e($ph[0]) ?>" alt="<?= e($ph[1]) ?>" loading="lazy" style="object-position:<?= e($ph[2]) ?>"><?php endif; ?>
          <span class="chip"><?= $r['category'] === 'tour' ? 'Tour' : 'Transfer' ?></span>
        </div>
        <div class="card-body">
          <p class="loc">&#9679; Island-wide</p>
          <h3><?= e($r['name']) ?></h3>
          <p class="meta">&#128339; <?= e($r['duration']) ?></p>
          <p class="desc"><?= e($r['description']) ?></p>
          <div class="card-foot">
            <p class="price"><small>From</small> $<?= number_format((float)$r['price_usd'], 0) ?></p>
            <a class="btn btn-small" href="bookings.php?action=new&amp;ride=<?= (int)$r['id'] ?>" data-tip="Book <?= e($r['name']) ?>">Book</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="section container">
  <header class="section-head reveal">
    <p class="eyebrow">What we do</p>
    <h2>Are You Ready To Explore The Island?</h2>
  </header>
  <div class="services">
    <article class="service reveal">
      <div class="icon" aria-hidden="true">&#128661;</div>
      <h3>Taxi Transfers</h3>
      <p>Pick-up and drop-off in air-conditioned cars and mini vans. Fixed prices, no meter surprises.</p>
      <a href="services.php#transfers">See transfers &rarr;</a>
    </article>
    <article class="service reveal">
      <div class="icon" aria-hidden="true">&#127965;</div>
      <h3>Island Tours</h3>
      <p>Half-day and full-day tours with a driver-guide: beaches, waterfalls, markets and sunsets.</p>
      <a href="services.php#tours">See tours &rarr;</a>
    </article>
    <article class="service reveal">
      <div class="icon" aria-hidden="true">&#128172;</div>
      <h3>24/7 Support</h3>
      <p>Questions or a late flight? Message us on WhatsApp or call and a real person will answer.</p>
      <a href="contact.php">Contact us &rarr;</a>
    </article>
  </div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<section class="section section-dark">
  <div class="container">
    <header class="section-head reveal">
      <p class="eyebrow">Testimonials</p>
      <h2>What Travellers Say About Us</h2>
    </header>
    <div class="testimonials">
      <?php foreach ($testimonials as [$name, $from, $quote]): ?>
      <figure class="quote reveal">
        <div class="stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <blockquote><?= e($quote) ?></blockquote>
        <figcaption><span class="avatar" aria-hidden="true"><?= e(mb_substr($name, 0, 1)) ?></span><strong><?= e($name) ?></strong><small><?= e($from) ?></small></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ TOP DESTINATIONS (external links) ============ -->
<section class="section container">
  <header class="section-head reveal">
    <p class="eyebrow">Plan your trip</p>
    <h2>Handy Travel Links</h2>
  </header>
  <ul class="pills">
    <li><a href="https://www.google.com/maps/place/St.+George's,+Grenada" target="_blank" rel="noopener">Island map</a></li>
    <li><a href="https://www.windy.com/" target="_blank" rel="noopener">Weather forecast</a></li>
    <li><a href="https://www.tripadvisor.com/" target="_blank" rel="noopener">Traveller reviews</a></li>
    <li><a href="https://www.timeanddate.com/worldclock/" target="_blank" rel="noopener">Local time</a></li>
    <li><a href="https://www.xe.com/" target="_blank" rel="noopener">Currency converter</a></li>
  </ul>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
