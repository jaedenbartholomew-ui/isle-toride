<?php
/**
 * config.php - site settings.
 * On a real host, change the database values below (or set them as
 * environment variables) and NEVER commit real passwords to GitHub.
 */
define('SITE_NAME', 'Isle Ride Taxi');
define('SITE_PHONE', '+1 555-010-2468');
define('SITE_EMAIL', 'hello@isleride.test');
define('SITE_ADDRESS', '12 Harbour Road, St. George\'s');

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'isle_ride');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
