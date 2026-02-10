<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';

$data = json_decode(file_get_contents("php://input"), true);
$lease_id = $data['lease_id'] ?? null;
$confirmation = $data['confirmation'] ?? '';

if (!$lease_id || $confirmation !== 'DELETE') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid lease ID or confirmation keyword']);
    exit;
}

try {
    // Get the equipment unit ID from the lease
    $stmt = $pdo->prepare("SELECT equipment_unit_id FROM leases WHERE id = ?");
    $stmt->execute([$lease_id]);
    $lease = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$lease) {
        echo json_encode(['success' => false, 'message' => 'Lease not found']);
        exit;
    }

    $equipment_unit_id = $lease['equipment_unit_id'];

    // Update the lease status to 'deleted'
    $updateLease = $pdo->prepare("UPDATE leases SET status = 'deleted', updated_at = NOW() WHERE id = ?");
    $updateLease->execute([$lease_id]);

    // Set the equipment unit back to 'available'
    $updateEquipment = $pdo->prepare("UPDATE equipment_units SET status = 'available' WHERE id = ?");
    $updateEquipment->execute([$equipment_unit_id]);

    echo json_encode(['success' => true, 'message' => 'Lease deleted and equipment made available']);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error', 'error' => $e->getMessage()]);
}
?>
