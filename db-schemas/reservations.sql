CREATE TABLE `reservations` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `status` ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',

  `contact_name` VARCHAR(255),
  `company_name` VARCHAR(255),

  `customer_id` INT DEFAULT NULL,
  `equipment_type_id` INT DEFAULT NULL,  -- FK to equipment_templates.id
  `quantity` INT DEFAULT 1,

  `pickup_date` DATE NOT NULL,
  `pickup_time` TIME DEFAULT NULL,
  `yard_location` VARCHAR(100) DEFAULT NULL,

  `notes` TEXT DEFAULT NULL,
  `internal_notes` TEXT DEFAULT NULL,     -- For internal use only (not shown to customer)
  `purpose` VARCHAR(255) DEFAULT NULL,    -- Optional field to describe reason (e.g. “seasonal job”)
  `priority` ENUM('low', 'medium', 'high') DEFAULT 'medium',

  `created_by` VARCHAR(100) DEFAULT NULL,
  `updated_by` VARCHAR(100) DEFAULT NULL,

  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),

  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`equipment_type_id`) REFERENCES `equipment_templates`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
