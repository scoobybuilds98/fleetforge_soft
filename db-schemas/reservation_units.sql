CREATE TABLE `reservation_units` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `reservation_id` INT(11) NOT NULL,
  `equipment_unit_id` INT(11) DEFAULT NULL,  -- ✅ must allow NULL

  `unit_number_snapshot` VARCHAR(100) DEFAULT NULL,
  `template_name_snapshot` VARCHAR(100) DEFAULT NULL,
  `status_at_reservation` VARCHAR(50) DEFAULT NULL,
  `lease_id_linked` INT(11) DEFAULT NULL,

  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),

  INDEX (`reservation_id`),
  INDEX (`equipment_unit_id`),

  CONSTRAINT `fk_reservation` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_equipment_unit` FOREIGN KEY (`equipment_unit_id`) REFERENCES `equipment_units` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
