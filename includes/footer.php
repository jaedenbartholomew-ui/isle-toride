</main>

<!-- Footer: links, newsletter, contact details -->
<footer class="site-footer">
  <div class="container footer-grid">
    <section aria-labelledby="f-about">
      <h2 id="f-about">Isle Ride Taxi</h2>
      <p>Licensed, air-conditioned taxis and friendly local drivers, available 24/7 across the island.</p>
      <p class="social">
        <a href="https://www.facebook.com/" target="_blank" rel="noopener" data-tip="Find us on Facebook" aria-label="Facebook">f</a>
        <a href="https://www.instagram.com/" target="_blank" rel="noopener" data-tip="Follow us on Instagram" aria-label="Instagram">in</a>
        <a href="https://wa.me/15550102468" target="_blank" rel="noopener" data-tip="Chat on WhatsApp" aria-label="WhatsApp">wa</a>
      </p>
    </section>

    <nav aria-labelledby="f-links">
      <h2 id="f-links">Quick Links</h2>
      <ul>
        <li><a href="about.php">About Us</a></li>
        <li><a href="services.php#transfers">Taxi Transfers</a></li>
        <li><a href="services.php#tours">Island Tours</a></li>
        <li><a href="contact.php">Contact Us</a></li>
      </ul>
    </nav>

    <section aria-labelledby="f-news">
      <h2 id="f-news">Newsletter</h2>
      <p>Get ride deals and island tips. Save up to 20% on tours.</p>
      <form action="subscribe.php" method="post" class="newsletter" novalidate>
        <?= csrf_field() ?>
        <label for="nl-email" class="sr-only">Email address</label>
        <input id="nl-email" type="email" name="email" placeholder="you@email.com" required>
        <button class="btn btn-small" type="submit">Subscribe</button>
      </form>
    </section>

    <section aria-labelledby="f-contact">
      <h2 id="f-contact">Contact</h2>
      <address>
        <?= e(SITE_ADDRESS) ?><br>
        <a href="tel:<?= e(preg_replace('/[^+\d]/', '', SITE_PHONE)) ?>"><?= e(SITE_PHONE) ?></a><br>
        <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
      </address>
    </section>
  </div>
  <div class="container footer-bottom">
    <p>&copy; <?= date('Y') ?> Isle Ride Taxi. A fictional business created for a web design course project.</p>
  </div>
</footer>

<button id="to-top" class="to-top" aria-label="Back to top" data-tip="Back to top">&uarr;</button>
</body>
</html>
