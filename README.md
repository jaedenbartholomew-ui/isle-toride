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



