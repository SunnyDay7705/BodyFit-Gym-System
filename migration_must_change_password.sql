-- Run this ONLY if you already have a bodyfit database (the app also tries to add it automatically).
ALTER TABLE members
    ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER status;
