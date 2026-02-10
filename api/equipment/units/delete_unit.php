<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid unit ID']);
  exit;
}

$id = intval($_GET['id']);

try {
  // Block if unit is on active or pending lease
  $check = $pdo->prepare("SELECT COUNT(*) FROM leases WHERE equipment_unit_id = :id AND status IN ('active', 'pending')");
  $check->execute([':id' => $id]);

  if ($check->fetchColumn() > 0) {
    echo json_encode(['success' => false, 'error' => 'Cannot delete unit. It is currently on lease.']);
    exit;
  }

  // Soft-delete: mark as inactive
  $stmt = $pdo->prepare("UPDATE equipment_units SET status = 'inactive' WHERE id = :id");
  $stmt->execute([':id' => $id]);

  echo json_encode(['success' => true, 'message' => 'Unit marked as inactive.']);

} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
