<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/validate.php');

try {
    // Required fields
    validateNotEmpty($_POST['contract_number'], 'Contract Number');
    validateAlphaNum($_POST['contract_number'], 'Contract Number');

    validateNotEmpty($_POST['customer_id'], 'Customer');
    validateNotEmpty($_POST['equipment_unit_id'], 'Equipment Unit');
    validateNotEmpty($_POST['start_date'], 'Start Date');

    // Optional: numeric checks for rate/mileage fields
    if (!empty($_POST['daily_rate']) && !is_numeric($_POST['daily_rate'])) {
        throw new Exception("Daily rate must be a valid number.");
    }
    if (!empty($_POST['weekly_rate']) && !is_numeric($_POST['weekly_rate'])) {
        throw new Exception("Weekly rate must be a valid number.");
    }
    if (!empty($_POST['monthly_rate']) && !is_numeric($_POST['monthly_rate'])) {
        throw new Exception("Monthly rate must be a valid number.");
    }

    if (!empty($_POST['estimated_mileage']) && !is_numeric($_POST['estimated_mileage'])) {
        throw new Exception("Estimated mileage must be a valid number.");
    }

    if (!empty($_POST['estimated_mileage_rate']) && !is_numeric($_POST['estimated_mileage_rate'])) {
        throw new Exception("Estimated mileage rate must be a valid number.");
    }

    if (!empty($_POST['insurance_cost']) && !is_numeric($_POST['insurance_cost'])) {
        throw new Exception("Insurance cost must be a valid number.");
    }

    if (!empty($_POST['warranty_cost']) && !is_numeric($_POST['warranty_cost'])) {
        throw new Exception("Warranty cost must be a valid number.");
    }

    if (!empty($_POST['early_return_credit']) && !is_numeric($_POST['early_return_credit'])) {
        throw new Exception("Early return credit must be a valid number.");
    }

    if (!empty($_POST['late_return_penalty']) && !is_numeric($_POST['late_return_penalty'])) {
        throw new Exception("Late return penalty must be a valid number.");
    }

    if (!empty($_POST['manual_adjustments']) && !is_numeric($_POST['manual_adjustments'])) {
        throw new Exception("Manual adjustments must be a valid number.");
    }

    // If everything passes, continue with DB logic...

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
    exit;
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

$unit = $pdo->prepare("SELECT * FROM equipment_units WHERE id = ?");
$unit->execute([$_POST['equipment_unit_id']]);
$unitFull = $unit->fetch(PDO::FETCH_ASSOC);
$equipmentSnapshotJson = json_encode($unitFull);

// Also fetch template name as before:
$templateName = '';
if (!empty($unitFull['template_id'])) {
    $tpl = $pdo->prepare("SELECT name FROM equipment_templates WHERE id = ?");
    $tpl->execute([$unitFull['template_id']]);
    $templateName = $tpl->fetchColumn();
}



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
  template_name_snapshot,
  equipment_snapshot_json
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
  :template_name_snapshot,
  :equipment_snapshot_json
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
        ':unit_number_snapshot' => $unitFull['unit_number'] ?? '',
        ':template_name_snapshot' => $templateName ?? '',
        ':equipment_snapshot_json' => $equipmentSnapshotJson

    ]);

// Get the newly inserted lease ID
$leaseId = $pdo->lastInsertId();

// Log pricing snapshot to customer_rate_history
$logStmt = $pdo->prepare("
  INSERT INTO customer_rate_history (
    customer_id, equipment_type, lease_id,
    daily_rate, weekly_rate, monthly_rate,
    change_type, change_source, change_notes, created_by
  )
  VALUES (
    :customer_id, :equipment_type, :lease_id,
    :daily_rate, :weekly_rate, :monthly_rate,
    :change_type, :change_source, :change_notes, :created_by
  )
");

$logStmt->execute([
    ':customer_id' => $_POST['customer_id'],
    ':equipment_type' => $templateName ?? 'Unknown',
    ':lease_id' => $leaseId,
    ':daily_rate' => parseDecimal($_POST['daily_rate'] ?? 0),
    ':weekly_rate' => parseDecimal($_POST['weekly_rate'] ?? 0),
    ':monthly_rate' => parseDecimal($_POST['monthly_rate'] ?? 0),
    ':change_type' => 'used_in_lease',
    ':change_source' => 'lease_creation',
    ':change_notes' => 'Rate used during lease creation.',
    ':created_by' => 'admin'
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
