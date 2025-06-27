<?php
require_once '../../includes/db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data['id']) || !is_numeric($data['id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid or missing customer ID']);
  exit;
}

try {
  $stmt = $pdo->prepare("
    UPDATE customers SET
      company_name = :company_name,
      contact_name = :contact_name,
      email = :email,
      phone = :phone,
      alt_phone = :alt_phone,
      address = :address,
      city = :city,
      state = :state,
      postal_code = :postal_code,
      country = :country,
      website = :website,
      tax_id = :tax_id,
      dot_number = :dot_number,
      mc_number = :mc_number,
      billing_contact_name = :billing_contact_name,
      billing_email = :billing_email,
      billing_phone = :billing_phone,
      billing_address = :billing_address,
      notes = :notes,
      status = :status,
      credit_limit = :credit_limit,
      payment_terms = :payment_terms,
      updated_at = :updated_at
    WHERE id = :id
  ");

  $stmt->execute([
    ':company_name' => $data['company_name'],
    ':contact_name' => $data['contact_name'],
    ':email' => $data['email'],
    ':phone' => $data['phone'] ?? null,
    ':alt_phone' => $data['alt_phone'] ?? null,
    ':address' => $data['address'] ?? null,
    ':city' => $data['city'] ?? null,
    ':state' => $data['state'] ?? null,
    ':postal_code' => $data['postal_code'] ?? null,
    ':country' => $data['country'] ?? null,
    ':website' => $data['website'] ?? null,
    ':tax_id' => $data['tax_id'] ?? null,
    ':dot_number' => $data['dot_number'] ?? null,
    ':mc_number' => $data['mc_number'] ?? null,
    ':billing_contact_name' => $data['billing_contact_name'] ?? null,
    ':billing_email' => $data['billing_email'] ?? null,
    ':billing_phone' => $data['billing_phone'] ?? null,
    ':billing_address' => $data['billing_address'] ?? null,
    ':notes' => $data['notes'] ?? null,
    ':status' => $data['status'] ?? 'active',
    ':credit_limit' => (isset($data['credit_limit']) && $data['credit_limit'] !== '' ? $data['credit_limit'] : null),
    ':payment_terms' => $data['payment_terms'] ?? null,
    ':updated_at' => date('Y-m-d H:i:s'),
    ':id' => $data['id']
  ]);

// Delete old tags
$pdo->prepare("DELETE FROM customer_tags WHERE customer_id = :id")->execute(['id' => $data['id']]);

// Insert new tags
if (!empty($data['tags']) && is_array($data['tags'])) {
  $tagStmt = $pdo->prepare("INSERT INTO customer_tags (customer_id, tag) VALUES (:customer_id, :tag)");
  foreach ($data['tags'] as $tag) {
    $tagStmt->execute([
      'customer_id' => $data['id'],
      'tag' => $tag
    ]);
  }
}


  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
