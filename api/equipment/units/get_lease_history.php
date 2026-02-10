<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

if (!isset($_GET['unit_id']) || !is_numeric($_GET['unit_id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid unit ID']);
  exit;
}

$unitId = intval($_GET['unit_id']);

try {
  $stmt = $pdo->prepare("
    SELECT 
      l.id, 
      l.start_date, l.end_date, l.status,
      l.daily_rate, l.weekly_rate, l.monthly_rate,
      l.estimated_mileage, l.actual_mileage,
      l.total_estimated_charge, l.final_total_charge,
      c.company_name
    FROM leases l
    LEFT JOIN customers c ON l.customer_id = c.id
    WHERE l.equipment_unit_id = :unit_id
    ORDER BY l.start_date DESC
  ");
  $stmt->execute(['unit_id' => $unitId]);

  echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
