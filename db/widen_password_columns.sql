-- Widen password columns so they can hold password_hash() values (60+ characters).
-- Until this runs, the app keeps saving md5 hashes (see mg_password_hash_for), so it is safe to
-- deploy the code first and run this afterwards.
--
-- 1. Check the current definitions first, and keep each column's NULL / DEFAULT setting:
SHOW COLUMNS FROM `users` LIKE 'usr_password';
SHOW COLUMNS FROM `accounts` LIKE 'acc_password';
SHOW COLUMNS FROM `bases` LIKE 'bas_pass';
SHOW COLUMNS FROM `agency` LIKE 'age_password';
SHOW COLUMNS FROM `customer` LIKE 'cus_password';
SHOW COLUMNS FROM `homepage_merchant` LIKE 'password';   -- already VARCHAR(255) in create_homepage_merchant.sql

-- 2. Widen them. If a column above is NULL-able or has no default, change NOT NULL DEFAULT ''
--    to match what SHOW COLUMNS printed before running.
ALTER TABLE `users`    MODIFY `usr_password` VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE `accounts` MODIFY `acc_password` VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE `bases`    MODIFY `bas_pass`     VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE `agency`   MODIFY `age_password` VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE `customer` MODIFY `cus_password` VARCHAR(255) NOT NULL DEFAULT '';

-- After this, each old md5 password is replaced with a password_hash() value the next time its
-- owner logs in, and new or changed passwords are saved with password_hash().
