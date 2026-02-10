<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid equipment unit ID']);
  exit;
}

$id = intval($_GET['id']);

try {
  $stmt = $pdo->prepare("
    SELECT 
      eu.id, eu.template_id, et.name AS template_name,
      eu.unit_number, eu.vin, eu.mileage, eu.gps_device_id, eu.tracking_provider,
      eu.ownership_type, eu.owner_company_id, eu.yard_location, eu.wheel_size, eu.tire_size,
      eu.axle_count, eu.license_plate, eu.license_state,
      eu.cvi_expiry, eu.registration_expiry, eu.mvi_expiry, eu.insurance_expiry,
      eu.inspection_notes, eu.notes, eu.tags,
      eu.cvi_document, eu.registration_document,
      eu.registration_interval_days, eu.cvi_interval_days, eu.mvi_interval_days,
      eu.status,
      eu.created_at, eu.updated_at,
      (
        SELECT COUNT(*) 
        FROM leases 
        WHERE equipment_unit_id = eu.id AND status = 'active'
      ) > 0 AS has_active_lease
    FROM equipment_units eu
    LEFT JOIN equipment_templates et ON eu.template_id = et.id
    WHERE eu.id = :id
  ");


  $stmt->execute([':id' => $id]);

  if ($stmt->rowCount() === 0) {
    echo json_encode(['success' => false, 'error' => 'Unit not found']);
  } else {
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if this unit is assigned to any active or pending lease
    $leaseCheck = $pdo->prepare("SELECT COUNT(*) FROM leases WHERE equipment_unit_id = :id AND status IN ('active', 'pending')");
    $leaseCheck->execute([':id' => $id]);
    $data['has_active_lease'] = $leaseCheck->fetchColumn() > 0;

    echo json_encode(['success' => true, 'data' => $data]);
  }
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}