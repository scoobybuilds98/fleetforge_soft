<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

// Validate required fields
$required = ['contract_number', 'customer_id', 'equipment_unit_id', 'start_date'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(["success" => false, "message" => "Missing required field: $field"]);
        exit;
    }
}

// Helper: convert empty or invalid decimal values to 0
function parseDecimal($value) {
    return ($value === '' || $value === null) ? 0 : (float)$value;
}

// Helper: convert boolean checkbox/dropdown values
function parseBool($value) {
    return (isset($value) && $value == '1') ? 1 : 0;
}

// Upload function
function uploadFile($inputName) {
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/uploads/';
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

    $filename = uniqid() . "_" . basename($_FILES[$inputName]['name']);
    $filepath = $targetDir . $filename;

    return move_uploaded_file($_FILES[$inputName]['tmp_name'], $filepath) ? $filename : null;
}

// Upload documents (if any)
$contractFile = uploadFile('contract_file');
$inspectionIn = uploadFile('inspection_in_file');
$inspectionOut = uploadFile('inspection_out_file');

try {

    // Fetch snapshot values
$customer = $pdo->prepare("SELECT contact_name, company_name FROM customers WHERE id = ?");
$customer->execute([$_POST['customer_id']]);
$cust = $customer->fetch(PDO::FETCH_ASSOC);

$unit = $pdo->prepare("
  SELECT eu.unit_number, et.name AS template_name
  FROM equipment_units eu
  LEFT JOIN equipment_templates et ON eu.template_id = et.id
  WHERE eu.id = ?
");
$unit->execute([$_POST['equipment_unit_id']]);
$eq = $unit->fetch(PDO::FETCH_ASSOC);


    $stmt = $pdo->prepare("
INSERT INTO leases (
  contract_number,
  customer_id,
  equipment_unit_id,
  start_date,
  end_date,
  status,
  daily_rate,
  weekly_rate,
  monthly_rate,
  rate_notes,
  estimated_mileage,
  estimated_mileage_rate,
  estimated_mileage_charge,
  early_return_credit,
  late_return_penalty,
  manual_adjustments,
  insurance_opt_in,
  insurance_cost,
  warranty_opt_in,
  warranty_cost,
  notes,
  contract_file,
  inspection_in_file,
  inspection_out_file,
  created_by,
  updated_by,
  customer_name_snapshot,
  company_name_snapshot,
  unit_number_snapshot,
  template_name_snapshot
)
VALUES (
  :contract_number,
  :customer_id,
  :equipment_unit_id,
  :start_date,
  :end_date,
  'pending',
  :daily_rate,
  :weekly_rate,
  :monthly_rate,
  :rate_notes,
  :estimated_mileage,
  :estimated_mileage_rate,
  :estimated_mileage_charge,
  :early_return_credit,
  :late_return_penalty,
  :manual_adjustments,
  :insurance_opt_in,
  :insurance_cost,
  :warranty_opt_in,
  :warranty_cost,
  :notes,
  :contract_file,
  :inspection_in_file,
  :inspection_out_file,
  :created_by,
  :updated_by,
  :customer_name_snapshot,
  :company_name_snapshot,
  :unit_number_snapshot,
  :template_name_snapshot
)
    ");

    $stmt->execute([
        ':contract_number' => $_POST['contract_number'],
        ':customer_id' => $_POST['customer_id'],
        ':equipment_unit_id' => $_POST['equipment_unit_id'],
        ':start_date' => $_POST['start_date'],
        ':end_date' => $_POST['end_date'] ?: null,
        ':daily_rate' => parseDecimal($_POST['daily_rate'] ?? 0),
        ':weekly_rate' => parseDecimal($_POST['weekly_rate'] ?? 0),
        ':monthly_rate' => parseDecimal($_POST['monthly_rate'] ?? 0),
        ':rate_notes' => $_POST['rate_notes'] ?? null,
        ':estimated_mileage' => (int)($_POST['estimated_mileage'] ?? 0),
        ':estimated_mileage_rate' => parseDecimal($_POST['estimated_mileage_rate'] ?? 0),
        ':estimated_mileage_charge' => 0,
        ':early_return_credit' => parseDecimal($_POST['early_return_credit'] ?? 0),
        ':late_return_penalty' => parseDecimal($_POST['late_return_penalty'] ?? 0),
        ':manual_adjustments' => parseDecimal($_POST['manual_adjustments'] ?? 0),
        ':insurance_opt_in' => parseBool($_POST['insurance_opt_in']),
        ':insurance_cost' => parseDecimal($_POST['insurance_cost'] ?? 0),
        ':warranty_opt_in' => parseBool($_POST['warranty_opt_in']),
        ':warranty_cost' => parseDecimal($_POST['warranty_cost'] ?? 0),
        ':notes' => $_POST['notes'] ?? null,
        ':contract_file' => $contractFile,
        ':inspection_in_file' => $inspectionIn,
        ':inspection_out_file' => $inspectionOut,
        ':created_by' => 'admin',
        ':updated_by' => 'admin',
        ':customer_name_snapshot' => $cust['contact_name'] ?? '',
        ':company_name_snapshot' => $cust['company_name'] ?? '',
        ':unit_number_snapshot' => $eq['unit_number'] ?? '',
        ':template_name_snapshot' => $eq['template_name'] ?? ''
    ]);
    // Set equipment status to 'on_lease'
$equipmentId = $_POST['equipment_unit_id'];
$pdo->prepare("UPDATE equipment_units SET status = 'on_lease' WHERE id = ?")
    ->execute([$equipmentId]);
    
    echo json_encode(["success" => true, "message" => "Lease created successfully."]);

} 


catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);
}
?>
