<?php
require_once '../../includes/db.php';
header('Content-Type: application/json');

try {
  $stmt = $pdo->query("
    SELECT 
      id,
      contact_name,
      company_name,
      email,
      phone,
      status
    FROM customers
    ORDER BY created_at DESC
  ");

  $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(['success' => true, 'customers' => $customers]);

} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
