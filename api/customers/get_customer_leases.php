<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid customer ID']);
  exit;
}

$customerId = intval($_GET['id']);

try {
  $stmt = $pdo->prepare("
    SELECT 
      l.id,
      l.start_date,
      l.end_date,
      l.status,
      l.total_estimated_charge,
      l.final_total_charge,
      eu.unit_number
    FROM leases l
    LEFT JOIN equipment_units eu ON l.equipment_unit_id = eu.id
    WHERE l.customer_id = :id
    ORDER BY l.start_date DESC
  ");
  $stmt->execute(['id' => $customerId]);

  echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
