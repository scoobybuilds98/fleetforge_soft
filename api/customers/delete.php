<?php
require_once '../../includes/db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id']) || !is_numeric($data['id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid customer ID']);
  exit;
}

try {
  $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
  $stmt->execute([$data['id']]);
  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
