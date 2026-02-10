<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

$unit_id = $_GET['unit_id'] ?? null;

if (!$unit_id || !is_numeric($unit_id)) {
  echo json_encode(['success' => false, 'error' => 'Missing or invalid unit ID']);
  exit;
}

try {
$stmt = $pdo->prepare("
  SELECT 
    log.old_status, log.new_status, log.reason, log.changed_by, log.changed_at,
    log.lease_id,
    l.contract_number AS contract_number
  FROM equipment_status_log log
  LEFT JOIN leases l ON log.lease_id = l.id
  WHERE log.equipment_unit_id = ?
  ORDER BY log.changed_at DESC
");

  $stmt->execute([$unit_id]);
  $changes = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['success' => true, 'data' => $changes]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}