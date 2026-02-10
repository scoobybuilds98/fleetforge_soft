<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid template ID']);
  exit;
}

$id = intval($_GET['id']);

try {
  $stmt = $pdo->prepare("DELETE FROM equipment_templates WHERE id = :id");
  $stmt->execute([':id' => $id]);

  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
