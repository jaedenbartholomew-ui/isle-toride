<?php
/**
 * header.php - shared top of every page: <head>, top bar and navigation.
 * Set before including:  $pageTitle (string), $activePage (string), $public (bool, optional)
 */
require_once __DIR__ . '/auth.php';
if (empty($public)) {
    require_login();               // everything except login/register needs an account
}
$user       = current_user();
$pageTitle  = $pageTitle  ?? SITE_NAME;
$activePage = $activePage ?? '';
$bodyClass  = $bodyClass  ?? '';
/**
 * ride_photo() - returns [file, alt text, CSS object-position] for a ride card,
 * or null when a ride has no photo (the card then keeps its colour gradient).
 */
function ride_photo(string $rideName): ?array
{
    $photos = [
        'Airport Transfer'        => ['airport-sunset.jpg',   'Aircraft at an airport gate at sunset',                 '50% 62%'],
        'Hotel to Hotel'          => ['beach-swings.jpg',     'Rope swings hanging over a calm beach',                 '50% 18%'],
        'Town Run'                => ['pitons-coast.jpg',     'Palm tree and beach hut on the coast below the Pitons', '85% 85%'],
        'Night Out Ride'          => ['airport-sunset.jpg',   'Orange and blue dusk sky over the airport',             '50% 38%'],
        'Island Highlights Tour'  => ['zipline.jpg',          'Visitor on a rainforest zip line wearing a pink helmet','50% 40%'],
        'Half Day Beach Tour'     => ['beach-swings.jpg',     'Sandy beach with gentle waves',                         '50% 80%'],
        'Rainforest & Waterfalls' => ['river-pool.jpg',       'Turquoise rock pool and small waterfall in the rainforest', '50% 55%'],
        'Sunset Coast Tour'       => ['pitons-coast.jpg',     'Tall green peak above the sea with a yacht at sunset',  '50% 25%'],
    ];
    return $photos[$rideName] ?? null;
}
function nav_class(string $name, string $active): string
{
    return $name === $active ? ' class="active" aria-current="page"' : '';
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Isle Ride Taxi - safe, air-conditioned taxis, airport transfers and island tours.">
  <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
  <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <script src="js/main.js" defer></script>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#main">Skip to main content</a>

<!-- Top bar: phone, email, account links -->
<div class="topbar">
  <div class="container topbar-inner">
    <p>
      <a href="tel:<?= e(preg_replace('/[^+\d]/', '', SITE_PHONE)) ?>" data-tip="Call us any time">&#9742; <?= e(SITE_PHONE) ?></a>
      <span class="sep" aria-hidden="true">|</span>
      <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
    </p>
    <p>
      <?php if ($user): ?>
        Hi, <strong><?= e(explode(' ', $user['full_name'])[0]) ?></strong>
        <?php if ($user['role'] === 'admin'): ?> &middot; <a href="admin.php">Admin</a><?php endif; ?>
        &middot; <a href="logout.php">Log out</a>
      <?php else: ?>
        <a href="login.php">Log in</a> &middot; <a href="register.php">Register</a>
      <?php endif; ?>
    </p>
  </div>
</div>

<!-- Main navigation -->
<header class="site-header">
  <div class="container nav-inner">
    <a class="brand" href="index.php" aria-label="Isle Ride Taxi home">
      <img src="images/logo.svg" alt="" width="44" height="44">
      <span>Isle Ride <small>Taxi &amp; Tours</small></span>
    </a>

    <button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="Open menu">
      <span></span><span></span><span></span>
    </button>

    <nav id="primary-nav" aria-label="Primary">
      <ul>
        <li><a href="index.php"<?= nav_class('home', $activePage) ?>>Home</a></li>
        <li><a href="about.php"<?= nav_class('about', $activePage) ?>>About Us</a></li>
        <li class="has-dropdown">
          <a href="services.php"<?= nav_class('rides', $activePage) ?> aria-haspopup="true">Rides &amp; Tours &#9662;</a>
          <ul class="dropdown">
            <li><a href="services.php#transfers">Taxi Transfers</a></li>
            <li><a href="services.php#tours">Island Tours</a></li>
          </ul>
        </li>
        <li><a href="bookings.php"<?= nav_class('bookings', $activePage) ?>>My Bookings</a></li>
        <li><a href="contact.php"<?= nav_class('contact', $activePage) ?>>Contact Us</a></li>
        <li><a class="btn btn-small" href="bookings.php?action=new">Book a Ride</a></li>
      </ul>
    </nav>
  </div>
</header>

<main id="main">
<?php if ($f = flash()): ?>
  <div class="container"><div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['msg']) ?></div></div>
<?php endif; ?>
