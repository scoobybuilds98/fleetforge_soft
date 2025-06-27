CREATE TABLE leases (
  id INT AUTO_INCREMENT PRIMARY KEY,

  -- Links
  customer_id INT NOT NULL,
  equipment_unit_id INT NOT NULL,

  -- Lease period
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  status ENUM('active', 'completed', 'cancelled', 'pending') DEFAULT 'pending',

  -- Custom pricing for this lease
  daily_rate DECIMAL(10,2) DEFAULT 0,
  weekly_rate DECIMAL(10,2) DEFAULT 0,
  monthly_rate DECIMAL(10,2) DEFAULT 0,
  rate_notes TEXT,

  -- Estimated mileage and upcharge
  estimated_mileage INT DEFAULT 0,
  estimated_mileage_rate DECIMAL(10,2) DEFAULT 0,
  estimated_mileage_charge DECIMAL(10,2) DEFAULT 0,

  -- Actual mileage (populated via Samsara at invoice time)
  actual_mileage INT DEFAULT 0,
  actual_mileage_charge DECIMAL(10,2) DEFAULT 0,

  -- Early return / late fee / adjustments
  early_return_credit DECIMAL(10,2) DEFAULT 0,
  late_return_penalty DECIMAL(10,2) DEFAULT 0,
  manual_adjustments DECIMAL(10,2) DEFAULT 0,

  -- Add-ons
  insurance_opt_in BOOLEAN DEFAULT FALSE,
  insurance_cost DECIMAL(10,2) DEFAULT 0,
  warranty_opt_in BOOLEAN DEFAULT FALSE,
  warranty_cost DECIMAL(10,2) DEFAULT 0,

  -- Notes and docs
  notes TEXT,
  contract_file VARCHAR(255),
  inspection_in_file VARCHAR(255),
  inspection_out_file VARCHAR(255),

  -- Billing
  total_estimated_charge DECIMAL(10,2) DEFAULT 0,
  final_total_charge DECIMAL(10,2) DEFAULT 0,

  -- Audit
  created_by VARCHAR(100),
  updated_by VARCHAR(100),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  FOREIGN KEY (customer_id) REFERENCES customers(id),
  FOREIGN KEY (equipment_unit_id) REFERENCES equipment_units(id)
);
