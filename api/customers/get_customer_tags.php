<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);
if (!$id) {
  echo json_encode(['success' => false, 'error' => 'Missing ID']);
  exit;
}

try {
  $stmt = $pdo->prepare("SELECT tag FROM customer_tags WHERE customer_id = :id");
  $stmt->execute(['id' => $id]);
  echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
