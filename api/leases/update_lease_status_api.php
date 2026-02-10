<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['id']) || empty($data['status'])) {
    echo json_encode([
        "success" => false,
        "message" => "Missing lease ID or new status."
    ]);
    exit;
}

$allowed_statuses = ['active', 'completed', 'cancelled'];
if (!in_array($data['status'], $allowed_statuses)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid status value."
    ]);
    exit;
}

try {
    // Update lease status
    $stmt = $pdo->prepare("UPDATE leases SET status = :status, updated_by = :updated_by, updated_at = NOW() WHERE id = :id");
    $stmt->execute([
        ':status' => $data['status'],
        ':updated_by' => $data['updated_by'] ?? 'system',
        ':id' => $data['id']
    ]);

    // If lease is completed or cancelled → mark equipment as available
    if (in_array($data['status'], ['completed', 'cancelled'])) {
        $stmt = $pdo->prepare("
            UPDATE equipment_units 
            SET status = 'available' 
            WHERE id = (
                SELECT equipment_unit_id FROM leases WHERE id = :lease_id
            )
        ");
        $stmt->execute([':lease_id' => $data['id']]);
    }
    elseif ($data['status'] === 'active') {
    $stmt = $pdo->prepare("
        UPDATE equipment_units 
        SET status = 'on_lease' 
        WHERE id = (
            SELECT equipment_unit_id FROM leases WHERE id = :lease_id
        )
    ");
    $stmt->execute([':lease_id' => $data['id']]);
}

    echo json_encode([
        "success" => true,
        "message" => "Lease status updated to '{$data['status']}'."
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error updating lease status: " . $e->getMessage()
    ]);
}

?>
