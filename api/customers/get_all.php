<?php
require_once '../../includes/db.php';
header('Content-Type: application/json');

try {
  $stmt = $pdo->query("
    SELECT 
      id,
      company_name,
      contact_name,
      email,
      phone,
      alt_phone,
      address,
      city,
      state,
      postal_code,
      country,
      website,
      tax_id,
      dot_number,
      mc_number,
      billing_contact_name,
      billing_email,
      billing_phone,
      billing_address,
      notes,
      status,
      credit_limit,
      payment_terms,
   
      created_at,
      updated_at
    FROM customers
    ORDER BY created_at DESC
  ");
  
  $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(['success' => true, 'customers' => $customers]);

} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
