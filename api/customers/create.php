<?php
require_once '../../includes/db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data['contact_name']) || empty($data['company_name']) || empty($data['email'])) {
  echo json_encode(['success' => false, 'error' => 'Missing required fields']);
  exit;
}

try {
  $stmt = $pdo->prepare("INSERT INTO customers (
    company_name, contact_name, email, phone, alt_phone,
    address, city, state, postal_code, country,
    website, tax_id, dot_number, mc_number,
    billing_contact_name, billing_email, billing_phone, billing_address,
    notes, status, credit_limit, payment_terms,
    created_at, updated_at
  ) VALUES (
    :company_name, :contact_name, :email, :phone, :alt_phone,
    :address, :city, :state, :postal_code, :country,
    :website, :tax_id, :dot_number, :mc_number,
    :billing_contact_name, :billing_email, :billing_phone, :billing_address,
    :notes, :status, :credit_limit, :payment_terms,
    :created_at, :updated_at
  )");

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
    ':credit_limit' => ($data['credit_limit'] === '' ? null : $data['credit_limit']),

    ':payment_terms' => $data['payment_terms'] ?? null,
    ':created_at' => date('Y-m-d H:i:s'),
    ':updated_at' => date('Y-m-d H:i:s')
  ]);

  $customerId = $pdo->lastInsertId();
    if (!empty($data['tags']) && is_array($data['tags'])) {
      $tagStmt = $pdo->prepare("INSERT INTO customer_tags (customer_id, tag) VALUES (:customer_id, :tag)");
      foreach ($data['tags'] as $tag) {
        $tagStmt->execute([
          'customer_id' => $customerId,
          'tag' => $tag
        ]);
      }
    }


  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

