<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['success' => false, 'error' => 'Invalid request']);
  exit;
}

$unitId = $_POST['unit_id'] ?? null;
$docType = $_POST['document_type'] ?? null;

if (!$unitId || !$docType || !isset($_FILES['file'])) {
  echo json_encode(['success' => false, 'error' => 'Missing required data']);
  exit;
}

// Validate file
$allowedTypes = ['application/pdf'];
$file = $_FILES['file'];

if ($file['error'] !== 0 || !in_array($file['type'], $allowedTypes)) {
  echo json_encode(['success' => false, 'error' => 'Invalid file']);
  exit;
}

// File storage path: /uploads/equipment/{unit_id}/
$uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/fleetforge/uploads/equipment/{$unitId}/";
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0777, true);
}

$filename = $docType === 'cvi_document' ? 'cvi.pdf' : 'registration.pdf';
$targetPath = $uploadDir . $filename;

// Move file
if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
  echo json_encode(['success' => false, 'error' => 'Failed to upload file']);
  exit;
}

// Save path to DB
$dbPath = "/fleetforge/uploads/equipment/{$unitId}/{$filename}";
$column = $docType === 'cvi_document' ? 'cvi_document' : 'registration_document';

try {
  $stmt = $pdo->prepare("UPDATE equipment_units SET $column = :path, updated_at = NOW() WHERE id = :id");
  $stmt->execute([
    ':path' => $dbPath,
    ':id' => $unitId
  ]);
  echo json_encode(['success' => true, 'path' => $dbPath]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
