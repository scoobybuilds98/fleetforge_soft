<?php
require_once '../../includes/db.php';
header('Content-Type: application/json');

$customerId = $_GET['id'] ?? null;

if (!$customerId || !is_numeric($customerId)) {
  echo json_encode(['success' => false, 'error' => 'Invalid customer ID']);
  exit;
}

try {
  $stmt = $pdo->prepare("
    SELECT tag 
    FROM customer_tags 
    WHERE customer_id = ?
  ");
  $stmt->execute([$customerId]);
  $tags = $stmt->fetchAll(PDO::FETCH_COLUMN);

  echo json_encode(['success' => true, 'tags' => $tags]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
