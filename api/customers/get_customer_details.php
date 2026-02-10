<?php
require_once '../../includes/db.php';
header('Content-Type: application/json');

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
  echo json_encode(['error' => 'Invalid ID']);
  exit;
}

try {
  $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
  $stmt->execute([$id]);
  $customer = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($customer) {
    echo json_encode($customer);
  } else {
    echo json_encode(['error' => 'Customer not found']);
  }

} catch (PDOException $e) {
  echo json_encode(['error' => $e->getMessage()]);
}
