CREATE TABLE `customer_rate_history` (
  `id` INT NOT NULL AUTO_INCREMENT,
  
  `customer_id` INT NOT NULL,
  `equipment_type` VARCHAR(255) NOT NULL,
  `lease_id` INT DEFAULT NULL,  -- ⬅️ Links to specific lease if applicable
  
  `daily_rate` DECIMAL(10,2) DEFAULT NULL,
  `weekly_rate` DECIMAL(10,2) DEFAULT NULL,
  `monthly_rate` DECIMAL(10,2) DEFAULT NULL,
  `yearly_rate` DECIMAL(10,2) DEFAULT NULL,

  `change_type` ENUM('created', 'updated', 'deleted', 'used_in_lease') DEFAULT 'created',
  `change_source` ENUM('manual', 'system', 'lease_creation') DEFAULT 'manual',
  `change_notes` TEXT DEFAULT NULL,
  
  `created_by` VARCHAR(100) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),

  FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`lease_id`) REFERENCES `leases` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
