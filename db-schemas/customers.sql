CREATE TABLE IF NOT EXISTS customers (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  company_name VARCHAR(255) NOT NULL,
  contact_name VARCHAR(255) NULL,
  email VARCHAR(255) NULL,
  phone VARCHAR(50) NULL,
  alt_phone VARCHAR(50) NULL,
  address VARCHAR(255) NULL,
  city VARCHAR(100) NULL,
  state VARCHAR(100) NULL,
  postal_code VARCHAR(20) NULL,
  country VARCHAR(100) NULL,
  website VARCHAR(255) NULL,
  tax_id VARCHAR(100) NULL,
  dot_number VARCHAR(100) NULL,
  mc_number VARCHAR(100) NULL,
  billing_contact_name VARCHAR(255) NULL,
  billing_email VARCHAR(255) NULL,
  billing_phone VARCHAR(50) NULL,
  billing_address VARCHAR(255) NULL,
  notes TEXT NULL,
  status ENUM('active','inactive','pending','suspended') NOT NULL DEFAULT 'active',
  credit_limit DECIMAL(12,2) NULL,
  payment_terms VARCHAR(100) NULL,
  lease_count INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2) Safe migration (adds only if missing)
ALTER TABLE customers
  ADD COLUMN IF NOT EXISTS deleted_at DATETIME NULL AFTER updated_at,
  ADD COLUMN IF NOT EXISTS lease_count INT UNSIGNED NOT NULL DEFAULT 0 AFTER payment_terms;

-- 3) Helpful indexes (non-breaking)
CREATE INDEX IF NOT EXISTS idx_customers_company     ON customers (company_name);
CREATE INDEX IF NOT EXISTS idx_customers_email       ON customers (email);
CREATE INDEX IF NOT EXISTS idx_customers_created_at  ON customers (created_at);
CREATE INDEX IF NOT EXISTS idx_customers_status      ON customers (status);

-- Optional (enable only if you confirm there are no duplicates; leave commented for now)
-- CREATE UNIQUE INDEX uq_customers_company_email ON customers (company_name, email);

-- 4) Backfill lease_count from existing leases data
--    (Counts all leases for each customer regardless of status)
UPDATE customers c
LEFT JOIN (
  SELECT customer_id, COUNT(*) AS cnt
  FROM leases
  GROUP BY customer_id
) x ON x.customer_id = c.id
SET c.lease_count = COALESCE(x.cnt, 0);

-- 5) Triggers to keep lease_count accurate going forward
DROP TRIGGER IF EXISTS trg_leases_after_insert_inc_customer_count;
DELIMITER $$
CREATE TRIGGER trg_leases_after_insert_inc_customer_count
AFTER INSERT ON leases
FOR EACH ROW
BEGIN
  UPDATE customers
  SET lease_count = lease_count + 1
  WHERE id = NEW.customer_id;
END$$
DELIMITER ;

DROP TRIGGER IF EXISTS trg_leases_after_update_move_customer_count;
DELIMITER $$
CREATE TRIGGER trg_leases_after_update_move_customer_count
AFTER UPDATE ON leases
FOR EACH ROW
BEGIN
  IF NEW.customer_id <> OLD.customer_id THEN
    UPDATE customers
    SET lease_count = GREATEST(lease_count - 1, 0)
    WHERE id = OLD.customer_id;

    UPDATE customers
    SET lease_count = lease_count + 1
    WHERE id = NEW.customer_id;
  END IF;
END$$
DELIMITER ;

-- Optional: only include if you physically delete leases (not typical)
DROP TRIGGER IF EXISTS trg_leases_after_delete_dec_customer_count;
DELIMITER $$
CREATE TRIGGER trg_leases_after_delete_dec_customer_count
AFTER DELETE ON leases
FOR EACH ROW
BEGIN
  UPDATE customers
  SET lease_count = GREATEST(lease_count - 1, 0)
  WHERE id = OLD.customer_id;
END$$