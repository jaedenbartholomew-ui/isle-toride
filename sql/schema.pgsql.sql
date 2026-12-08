-- ============================================================
-- Isle Ride Taxi - PostgreSQL schema (used on Render.com)
-- Applied automatically by scripts/init_db.php on every deploy.
-- Same tables as schema.sql (MySQL); only the syntax differs.
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
  id            SERIAL PRIMARY KEY,
  full_name     VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          VARCHAR(10)  NOT NULL DEFAULT 'customer' CHECK (role IN ('customer','admin')),
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS rides (
  id          SERIAL PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  category    VARCHAR(10)  NOT NULL CHECK (category IN ('transfer','tour')),
  description VARCHAR(255) NOT NULL,
  duration    VARCHAR(40)  NOT NULL,
  price_usd   NUMERIC(8,2) NOT NULL,
  theme       SMALLINT     NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS bookings (
  id         SERIAL PRIMARY KEY,
  user_id    INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  ride_id    INTEGER NOT NULL REFERENCES rides(id),
  pickup     VARCHAR(150) NOT NULL,
  dropoff    VARCHAR(150) NOT NULL,
  pickup_at  TIMESTAMP NOT NULL,
  passengers SMALLINT NOT NULL DEFAULT 1,
  notes      VARCHAR(255),
  status     VARCHAR(10) NOT NULL DEFAULT 'pending' CHECK (status IN ('pending','confirmed','completed','cancelled')),
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS messages (
  id         SERIAL PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  subject    VARCHAR(150) NOT NULL,
  body       TEXT NOT NULL,
  is_read    SMALLINT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS subscribers (
  id         SERIAL PRIMARY KEY,
  email      VARCHAR(150) NOT NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
-- SEED (only run when the rides table is empty)
INSERT INTO rides (name, category, description, duration, price_usd, theme) VALUES
('Airport Transfer','transfer','Meet-and-greet pick-up from the airport to any hotel on the island.','45 min',45.00,1),
('Hotel to Hotel','transfer','Door-to-door private ride between resorts and guesthouses.','30 min',30.00,2),
('Town Run','transfer','Quick ride around the capital for shopping, markets and the harbour.','20 min',15.00,3),
('Night Out Ride','transfer','Safe late-night pick-up from restaurants, bars and beach parties.','25 min',25.00,4),
('Island Highlights Tour','tour','Waterfalls, forts, a spice market and a chocolate factory in one day.','8 hours',120.00,1),
('Half Day Beach Tour','tour','The best beaches on the south coast with time for a swim.','4 hours',80.00,2),
('Rainforest & Waterfalls','tour','Scenic drive and short guided walk to hidden falls.','4 hours',85.00,3),
('Sunset Coast Tour','tour','Golden-hour drive along the coast with a rum-punch stop.','3 hours',70.00,4);
