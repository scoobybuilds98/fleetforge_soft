
CREATE TABLE `equipment_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `default_length_ft` decimal(5,2) DEFAULT NULL,
  `default_height_ft` decimal(5,2) DEFAULT NULL,
  `default_wheel_size` varchar(50) DEFAULT NULL,
  `default_tire_size` varchar(50) DEFAULT NULL,
  `default_axle_count` int(11) DEFAULT NULL,
  `default_ownership_type` enum('owned','leased','brokered') DEFAULT NULL,
  `default_yard_location` varchar(100) DEFAULT NULL,
  `default_notes` text DEFAULT NULL,
  `default_mvi_interval_days` int(11) DEFAULT NULL,
  `default_cvi_interval_days` int(11) DEFAULT NULL,
  `default_registration_interval_days` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
