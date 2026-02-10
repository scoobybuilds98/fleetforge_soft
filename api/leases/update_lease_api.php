<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['id'])) {
    echo json_encode(["success" => false, "message" => "Missing lease ID."]);
    exit;
}

// Helpers
function parseDecimal($val) {
    return ($val === '' || $val === null) ? 0 : (float)$val;
}
function parseBool($val) {
    return (isset($val) && $val == '1') ? 1 : 0;
}

try {
    $stmt = $pdo->prepare("
        UPDATE leases SET
            contract_number = :contract_number,
            customer_id = :customer_id,
            equipment_unit_id = :equipment_unit_id,
            start_date = :start_date,
            end_date = :end_date,
            daily_rate = :daily_rate,
            weekly_rate = :weekly_rate,
            monthly_rate = :monthly_rate,
            rate_notes = :rate_notes,
            estimated_mileage = :estimated_mileage,
            estimated_mileage_rate = :estimated_mileage_rate,
            estimated_mileage_charge = :estimated_mileage_charge,
            early_return_credit = :early_return_credit,
            late_return_penalty = :late_return_penalty,
            manual_adjustments = :manual_adjustments,
            insurance_opt_in = :insurance_opt_in,
            insurance_cost = :insurance_cost,
            warranty_opt_in = :warranty_opt_in,
            warranty_cost = :warranty_cost,
            notes = :notes,
            contract_file = :contract_file,
            inspection_in_file = :inspection_in_file,
            inspection_out_file = :inspection_out_file,
            status = :status,
            updated_by = :updated_by,
            updated_at = NOW()
        WHERE id = :id
    ");

    $stmt->execute([
        ':contract_number' => $data['contract_number'],
        ':customer_id' => $data['customer_id'],
        ':equipment_unit_id' => $data['equipment_unit_id'],
        ':start_date' => $data['start_date'],
        ':end_date' => $data['end_date'] ?? null,
        ':daily_rate' => parseDecimal($data['daily_rate'] ?? 0),
        ':weekly_rate' => parseDecimal($data['weekly_rate'] ?? 0),
        ':monthly_rate' => parseDecimal($data['monthly_rate'] ?? 0),
        ':rate_notes' => $data['rate_notes'] ?? null,
        ':estimated_mileage' => (int)($data['estimated_mileage'] ?? 0),
        ':estimated_mileage_rate' => parseDecimal($data['estimated_mileage_rate'] ?? 0),
        ':estimated_mileage_charge' => parseDecimal($data['estimated_mileage_charge'] ?? 0),
        ':early_return_credit' => parseDecimal($data['early_return_credit'] ?? 0),
        ':late_return_penalty' => parseDecimal($data['late_return_penalty'] ?? 0),
        ':manual_adjustments' => parseDecimal($data['manual_adjustments'] ?? 0),
        ':insurance_opt_in' => parseBool($data['insurance_opt_in']),
        ':insurance_cost' => parseDecimal($data['insurance_cost'] ?? 0),
        ':warranty_opt_in' => parseBool($data['warranty_opt_in']),
        ':warranty_cost' => parseDecimal($data['warranty_cost'] ?? 0),
        ':notes' => $data['notes'] ?? null,
        ':contract_file' => $data['contract_file'] ?? null,
        ':inspection_in_file' => $data['inspection_in_file'] ?? null,
        ':inspection_out_file' => $data['inspection_out_file'] ?? null,
        ':status' => $data['status'] ?? 'pending',
        ':updated_by' => $data['updated_by'] ?? 'system',
        ':id' => $data['id']
    ]);
// If lease was marked completed, set unit back to available
if ($data['status'] === 'completed') {
    $stmtUnit = $pdo->prepare("UPDATE equipment_units SET status = 'available' WHERE id = ?");
    $stmtUnit->execute([$data['equipment_unit_id']]);
}

    echo json_encode(["success" => true, "message" => "Lease updated successfully."]);

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
?>
