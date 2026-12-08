# Isle Ride Taxi - Web Design Final Project

A fictional taxi & island-tour company website built from scratch with **HTML5, CSS3, JavaScript, PHP and MySQL**.
Layout inspired by a tour-operator homepage (hero slider, welcome, popular cards, services, testimonials, footer) but with original name, artwork and content.

## Features (mapped to the rubric)
| Rubric item | Where |
|---|---|
| 5+ pages, consistent nav, internal + external links | `index, about, services, bookings, contact` (+ `login, register, admin`) |
| Login required before viewing site | `includes/header.php` calls `require_login()`; `login.php`, `register.php` |
| MySQL + CRUD | `bookings.php` (create / read / update / delete), `admin.php` (status update, delete messages) |
| Contact form saved in DB | `contact.php` -> `messages` table, read in `admin.php` |
| Security | `password_hash`, prepared statements (PDO), CSRF tokens, `htmlspecialchars`, session regeneration, ownership checks, server-side validation |
| Responsive + UX | CSS Grid/Flexbox, media queries, mobile menu, tables become cards on phones |
| Transitions, tooltips, alt-text | `css/style.css` (`data-tip` tooltips, hover/reveal animations), SVG `aria-label`s |
| JavaScript | `js/main.js`: slider, validation, strength meter, price estimator, filter, counters, scroll reveal |

## Folder structure
```
index.php  about.php  services.php  bookings.php  contact.php
login.php  register.php  logout.php  subscribe.php  admin.php
css/style.css   js/main.js   images/*.svg
includes/  config.php  db.php  auth.php  header.php  footer.php
sql/schema.sql
```

## Run locally
1. Install XAMPP / MAMP / Laragon (Apache + PHP + MySQL).
2. Copy this folder into `htdocs/` (e.g. `htdocs/isle-ride-taxi`).
3. Open phpMyAdmin > **Import** > choose `sql/schema.sql`.
4. Check DB user/password in `includes/config.php`.
5. Visit `http://localhost/isle-ride-taxi/` - you will be sent to the login page.

**Demo admin:** `admin@isleride.test` / `Admin123!` (change before going live). Register a new account for a customer.

## Hosting on Render.com (what the teacher asked for)
Render has no PHP runtime, so the project ships a `Dockerfile` (Apache + PHP 8.3) and a `render.yaml` blueprint. Render's free database is **PostgreSQL**, so the code supports it (`includes/db.php` switches to PostgreSQL when `DATABASE_URL` exists; tables are in `sql/schema.pgsql.sql`). The MySQL version still works locally with XAMPP.

1. Push the project to a GitHub repository (the Dockerfile must be in the repo root).
2. On render.com: **New +** > **Blueprint** > connect the repo. Render reads `render.yaml` and creates the web service and the free database.
3. When asked for `ADMIN_PASSWORD`, type a strong password (this becomes the admin login: `admin@isleride.test`).
4. Wait for the first deploy. On start-up `scripts/init_db.php` creates the tables, adds the 8 rides and the admin account automatically.
5. Open the `https://isle-ride-taxi.onrender.com` URL Render gives you and put it in your report.

Notes: free services sleep after 15 minutes idle (first visit takes ~50 s to wake), and free Render databases expire after 30 days, so check your course deadline. `includes/`, `sql/` and `scripts/` are blocked from the web by `.htaccess`.

## Report outline (for your submission)
1. Introduction & objectives  2. Business description  3. Technologies  4. Design & implementation  5. Database design (tables: users, rides, bookings, messages, subscribers)  6. Testing & deployment (add your hosted URL)  7. Reflection.
**AI disclosure:** the rubric requires you to include your prompts in the report.
