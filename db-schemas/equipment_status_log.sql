CREATE TABLE equipment_status_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  unit_id INT,
  old_status VARCHAR(50),
  new_status VARCHAR(50),
  changed_by VARCHAR(100),
  reason TEXT,
  changed_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
