<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid template ID']);
  exit;
}

$id = intval($_GET['id']);

try {
  $stmt = $pdo->prepare("SELECT * FROM equipment_templates WHERE id = :id");
  $stmt->execute([':id' => $id]);

  if ($stmt->rowCount() === 0) {
    echo json_encode(['success' => false, 'error' => 'Template not found']);
  } else {
    echo json_encode(['success' => true, 'data' => $stmt->fetch(PDO::FETCH_ASSOC)]);
  }
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
