/**
 * main.js - interactivity for Isle Ride Taxi (plain JavaScript, no libraries).
 * Features: mobile menu, hero slider, scroll reveal, animated counters,
 * live form validation, password strength meter, booking price estimate,
 * table filter, delete confirmation, back-to-top button.
 */
document.addEventListener('DOMContentLoaded', () => {

  /* ---------- 1. Mobile menu + dropdown ---------- */
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.getElementById('primary-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open);
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    });
  }
  document.querySelectorAll('.has-dropdown > a').forEach(a => {
    a.addEventListener('keydown', e => {            // keyboard users can open the dropdown with Space
      if (e.key === ' ') { e.preventDefault(); a.parentElement.classList.toggle('open'); }
    });
  });

  /* ---------- 2. Hero slider ---------- */
  const hero = document.querySelector('.hero');
  if (hero) {
    const slides = [...hero.querySelectorAll('.slide')];
    const dotsBox = hero.querySelector('.dots');
    let index = 0, timer;
    const dots = slides.map((_, i) => {
      const b = document.createElement('button');
      b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      b.addEventListener('click', () => { show(i); restart(); });
      dotsBox.appendChild(b);
      return b;
    });
    function show(i) {
      index = (i + slides.length) % slides.length;
      slides.forEach((s, n) => s.classList.toggle('active', n === index));
      dots.forEach((d, n) => d.classList.toggle('active', n === index));
    }
    const restart = () => { clearInterval(timer); timer = setInterval(() => show(index + 1), 6000); };
    hero.querySelector('.prev').addEventListener('click', () => { show(index - 1); restart(); });
    hero.querySelector('.next').addEventListener('click', () => { show(index + 1); restart(); });
    hero.addEventListener('mouseenter', () => clearInterval(timer));   // pause on hover
    hero.addEventListener('mouseleave', restart);
    show(0); restart();
  }

  /* ---------- 3. Scroll-reveal animation ---------- */
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { threshold: 0.12 });
    reveals.forEach((el, i) => { el.style.transitionDelay = (i % 4) * 80 + 'ms'; io.observe(el); });
  } else { reveals.forEach(el => el.classList.add('in')); }

  /* ---------- 4. Animated counters ---------- */
  document.querySelectorAll('[data-count]').forEach(el => {
    const target = +el.dataset.count;
    const run = () => {
      const start = performance.now(), dur = 1400;
      const step = t => {
        const p = Math.min((t - start) / dur, 1);
        el.textContent = Math.floor(target * (1 - Math.pow(1 - p, 3))).toLocaleString();
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
      const o = new IntersectionObserver(([en]) => { if (en.isIntersecting) { run(); o.disconnect(); } });
      o.observe(el);
    } else { el.textContent = target.toLocaleString(); }
  });

  /* ---------- 5. Form validation (client-side; PHP re-checks everything) ---------- */
  function validateField(input) {
    const box = input.closest('.field');
    if (!box) return true;
    const msg = box.querySelector('.err');
    let error = '';
    const v = input.value.trim();
    if (input.required && !v) error = 'This field is required.';
    else if (input.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) error = 'Enter a valid email address.';
    else if (input.minLength > 0 && v && v.length < input.minLength) error = 'Please enter at least ' + input.minLength + ' characters.';
    else if (input.type === 'number' && v && (+v < +input.min || +v > +input.max)) error = 'Choose a number from ' + input.min + ' to ' + input.max + '.';
    else if (input.dataset.match && v !== document.getElementById(input.dataset.match).value) error = 'Passwords do not match.';
    else if (input.id === 'password' && input.hasAttribute('data-strength') && v && !/\d/.test(v)) error = 'Include at least one number.';
    else if (input.hasAttribute('data-future') && v && new Date(v) < new Date()) error = 'Pick a time in the future.';
    if (msg) msg.textContent = error;
    box.classList.toggle('invalid', !!error);
    box.classList.toggle('valid', !error && !!v);
    input.setAttribute('aria-invalid', error ? 'true' : 'false');
    return !error;
  }
  document.querySelectorAll('form[data-validate]').forEach(form => {
    const fields = [...form.querySelectorAll('input:not([type=hidden]), select, textarea')];
    fields.forEach(f => {
      f.addEventListener('blur', () => validateField(f));
      f.addEventListener('input', () => { if (f.closest('.field')?.classList.contains('invalid')) validateField(f); });
    });
    form.addEventListener('submit', e => {
      const bad = fields.filter(f => !validateField(f));
      if (bad.length) { e.preventDefault(); bad[0].focus(); }
    });
  });

  /* ---------- 6. Password strength meter ---------- */
  const pw = document.querySelector('[data-strength]');
  if (pw) {
    const bar = pw.parentElement.querySelector('.meter span');
    pw.addEventListener('input', () => {
      const v = pw.value;
      let score = 0;
      if (v.length >= 8) score++; if (/\d/.test(v)) score++; if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++; if (/[^A-Za-z0-9]/.test(v)) score++;
      bar.style.width = score * 25 + '%';
      bar.style.background = ['#c8362b', '#c8362b', '#e0a100', '#2e9a4f', '#0c6b3d'][score];
    });
  }

  /* ---------- 7. Character counter (contact form) ---------- */
  document.querySelectorAll('[data-counter]').forEach(t => {
    const out = document.getElementById(t.dataset.counter);
    const upd = () => out.textContent = t.value.length;
    t.addEventListener('input', upd); upd();
  });

  /* ---------- 8. Booking price estimate ---------- */
  const rideSel = document.getElementById('ride_id'), pax = document.getElementById('passengers'), est = document.getElementById('estimate');
  if (rideSel && pax && est) {
    const calc = () => {
      const opt = rideSel.selectedOptions[0];
      const base = opt && opt.dataset.price ? parseFloat(opt.dataset.price) : null;
      if (base === null) { est.textContent = 'choose a ride'; return; }
      const extra = Math.max(0, (parseInt(pax.value, 10) || 1) - 4) * 5;
      est.textContent = '$' + (base + extra).toFixed(2);
    };
    rideSel.addEventListener('change', calc); pax.addEventListener('input', calc); calc();
  }

  /* ---------- 9. Live table filter ---------- */
  const filter = document.querySelector('[data-filter]');
  if (filter) {
    const rows = document.querySelectorAll(filter.dataset.filter);
    filter.addEventListener('input', () => {
      const q = filter.value.toLowerCase();
      rows.forEach(r => r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none');
    });
  }

  /* ---------- 10. Confirm before delete, auto-submit selects ---------- */
  document.querySelectorAll('form[data-confirm]').forEach(f =>
    f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
  document.querySelectorAll('[data-autosubmit]').forEach(s => s.addEventListener('change', () => s.form.submit()));

  /* ---------- 11. Back-to-top button ---------- */
  const top = document.getElementById('to-top');
  if (top) {
    window.addEventListener('scroll', () => top.classList.toggle('show', window.scrollY > 500), { passive: true });
    top.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ---------- 12. Flash messages fade out ---------- */
  document.querySelectorAll('.alert-success').forEach(a => setTimeout(() => { a.style.transition = 'opacity .6s'; a.style.opacity = 0; }, 5000));
});
