-- ============================================================
--  BODY FIT – Gym Membership Tracker
--  Database Schema + Seed Data
--  Import via phpMyAdmin or: mysql -u root -p < bodyfit_db.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS bodyfit_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bodyfit_db;

-- ─── Drop tables in safe order ───────────────────────────────
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS memberships;
DROP TABLE IF EXISTS plans;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS admins;

-- ─── admins ──────────────────────────────────────────────────
CREATE TABLE admins (
    admin_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─── members ─────────────────────────────────────────────────
CREATE TABLE members (
    member_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    status     ENUM('active','expired','suspended') NOT NULL DEFAULT 'active',
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,   -- 1 = member must set a new password on first login
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─── plans ───────────────────────────────────────────────────
CREATE TABLE plans (
    plan_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100)   NOT NULL,
    price         DECIMAL(10,2)  NOT NULL,
    duration_days INT UNSIGNED   NOT NULL,
    description   TEXT
) ENGINE=InnoDB;

-- ─── memberships ─────────────────────────────────────────────
CREATE TABLE memberships (
    membership_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    plan_id       INT UNSIGNED NOT NULL,
    member_id     INT UNSIGNED NOT NULL,
    admin_id      INT UNSIGNED NOT NULL,
    start_date    DATE         NOT NULL,
    expiry_date   DATE         NOT NULL,
    end_date      DATE,
    status        ENUM('active','expired','suspended') NOT NULL DEFAULT 'active',
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (plan_id)   REFERENCES plans(plan_id)   ON DELETE RESTRICT,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id)  REFERENCES admins(admin_id)  ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ─── payments ────────────────────────────────────────────────
CREATE TABLE payments (
    payment_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    membership_id  INT UNSIGNED   NOT NULL,
    member_id      INT UNSIGNED   NOT NULL,
    amount         DECIMAL(10,2)  NOT NULL,
    payment_date   DATE           NOT NULL,
    payment_status ENUM('paid','pending','failed') NOT NULL DEFAULT 'paid',
    payment_method ENUM('cash','gcash','card')     NOT NULL DEFAULT 'cash',
    FOREIGN KEY (membership_id) REFERENCES memberships(membership_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id)     REFERENCES members(member_id)         ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─── attendance ──────────────────────────────────────────────
CREATE TABLE attendance (
    attendance_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    checkin_time  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    checkout_time TIMESTAMP    NULL,
    member_id     INT UNSIGNED NOT NULL,
    admin_id      INT UNSIGNED NOT NULL,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id)  REFERENCES admins(admin_id)   ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
--  SEED DATA
-- ============================================================

-- ─── Admin accounts ──────────────────────────────────────────
-- Password for all admins: Admin@123
INSERT INTO admins (full_name, email, password) VALUES
('Super Admin',      'admin@bodyfit.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Zyrelle Cagalawan','zyrelle@bodyfit.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jolyssa Ramalla',  'jolyssa@bodyfit.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Sanny Cuadra',     'sanny@bodyfit.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ─── Membership plans ────────────────────────────────────────
INSERT INTO plans (name, price, duration_days, description) VALUES
('Basic Monthly',    399.00,   30,  'Access to gym floor and basic equipment'),
('Standard Monthly', 699.00,   30,  'All Basic perks + locker and towel service'),
('Premium Monthly',  999.00,   30,  'All Standard perks + personal trainer session'),
('Basic Quarterly',  999.00,   90,  'Basic plan billed every 3 months'),
('Premium Annual',   8999.00, 365,  'Best value – full access for a full year');

-- ─── Member accounts ─────────────────────────────────────────
-- Password for all members: Member@123
INSERT INTO members (full_name, email, password, status) VALUES
('Juan Dela Cruz',   'juan@example.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
('Maria Santos',     'maria@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
('Pedro Reyes',      'pedro@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
('Ana Lim',          'ana@example.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'suspended'),
('Carlo Bautista',   'carlo@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
('Grace Villanueva', 'grace@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
('Rico Mendoza',     'rico@example.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'expired'),
('Liza Torres',      'liza@example.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active');

-- ─── Memberships ─────────────────────────────────────────────
INSERT INTO memberships (plan_id, member_id, admin_id, start_date, expiry_date, end_date, status) VALUES
(3, 1, 1, '2026-03-01', '2026-04-30', '2026-04-30', 'active'),
(2, 2, 1, '2026-03-15', '2026-05-10', '2026-05-10', 'active'),
(1, 3, 2, '2026-04-01', '2026-05-01', '2026-05-01', 'active'),
(1, 4, 1, '2026-02-01', '2026-03-03', '2026-03-03', 'suspended'),
(5, 5, 2, '2026-01-01', '2026-12-31', '2026-12-31', 'active'),
(2, 6, 3, '2026-04-10', '2026-05-10', '2026-05-10', 'active'),
(1, 7, 1, '2025-12-01', '2025-12-31', '2025-12-31', 'expired'),
(3, 8, 2, '2026-04-01', '2026-04-28', '2026-04-28', 'active');

-- ─── Payments ────────────────────────────────────────────────
INSERT INTO payments (membership_id, member_id, amount, payment_date, payment_status, payment_method) VALUES
(1, 1, 999.00,  '2026-03-01', 'paid', 'gcash'),
(2, 2, 699.00,  '2026-03-15', 'paid', 'cash'),
(3, 3, 399.00,  '2026-04-01', 'paid', 'cash'),
(4, 4, 399.00,  '2026-02-01', 'paid', 'card'),
(5, 5, 8999.00, '2026-01-01', 'paid', 'card'),
(6, 6, 699.00,  '2026-04-10', 'paid', 'gcash'),
(7, 7, 399.00,  '2025-12-01', 'paid', 'cash'),
(8, 8, 999.00,  '2026-04-01', 'paid', 'gcash');

-- ─── Attendance ──────────────────────────────────────────────
INSERT INTO attendance (checkin_time, checkout_time, member_id, admin_id) VALUES
('2026-04-22 06:15:00', '2026-04-22 07:45:00', 1, 1),
('2026-04-22 07:00:00', '2026-04-22 08:30:00', 2, 1),
('2026-04-22 08:10:00', NULL,                  3, 2),
('2026-04-21 17:00:00', '2026-04-21 18:20:00', 5, 2),
('2026-04-21 06:30:00', '2026-04-21 07:55:00', 6, 3),
('2026-04-20 09:00:00', '2026-04-20 10:15:00', 8, 1),
('2026-04-20 07:15:00', '2026-04-20 08:45:00', 1, 1),
('2026-04-19 18:00:00', '2026-04-19 19:30:00', 2, 2),
('2026-04-19 06:00:00', '2026-04-19 07:00:00', 5, 3),
('2026-04-18 08:00:00', '2026-04-18 09:30:00', 3, 1);

-- ============================================================
--  DEFAULT LOGIN CREDENTIALS
--  Admin  →  admin@bodyfit.com   /  Admin@123
--  Member →  juan@example.com   /  Member@123
--
--  NOTE: The hashed password '$2y$10$92IXUNpkjO0rOQ5byMi...'
--  is the bcrypt hash of the string "password".
--  After importing, log in with:
--    Admin  email: admin@bodyfit.com  | password: password
--    Member email: juan@example.com   | password: password
--  Then change passwords from the profile/admin panel.
-- ============================================================
