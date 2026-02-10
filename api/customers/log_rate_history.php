<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

$data = json_decode(file_get_contents("php://input"), true);

$customer_id = $data['customer_id'] ?? null;
$equipment_type = $data['equipment_type'] ?? null;
$daily_rate = $data['daily_rate'] ?? null;
$weekly_rate = $data['weekly_rate'] ?? null;
$monthly_rate = $data['monthly_rate'] ?? null;
$lease_id = $data['lease_id'] ?? null;
$change_type = $data['change_type'] ?? 'created';
$change_source = $data['change_source'] ?? 'manual';
$change_notes = $data['change_notes'] ?? null;
$created_by = $data['created_by'] ?? 'system';

if (!$customer_id || !$equipment_type) {
    http_response_code(400);
    echo json_encode(["error" => "Missing required fields."]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO customer_rate_history (
            customer_id, equipment_type, lease_id,
            daily_rate, weekly_rate, monthly_rate,
            change_type, change_source, change_notes, created_by
        ) VALUES (
            :customer_id, :equipment_type, :lease_id,
            :daily_rate, :weekly_rate, :monthly_rate, :yearly_rate,
            :change_type, :change_source, :change_notes, :created_by
        )
    ");
    $stmt->execute([
        ':customer_id' => $customer_id,
        ':equipment_type' => $equipment_type,
        ':lease_id' => $lease_id,
        ':daily_rate' => $daily_rate,
        ':weekly_rate' => $weekly_rate,
        ':monthly_rate' => $monthly_rate,
        ':change_type' => $change_type,
        ':change_source' => $change_source,
        ':change_notes' => $change_notes,
        ':created_by' => $created_by,
    ]);

    echo json_encode(["success" => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
}
