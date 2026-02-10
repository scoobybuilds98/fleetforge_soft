<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';

$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

$lease_id = $data['lease_id'] ?? null;
$confirmation = strtolower(trim($data['confirmation'] ?? ''));

if (!$lease_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing lease ID']);
    exit;
}

if ($confirmation !== 'delete') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => "You must type 'delete' exactly."]);
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT equipment_unit_id FROM leases WHERE id = ?");
    $stmt->execute([$lease_id]);
    $lease = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$lease) {
        throw new Exception("Lease not found.");
    }

    $equipment_unit_id = $lease['equipment_unit_id'];

    $pdo->prepare("DELETE FROM customer_rate_history WHERE lease_id = ?")->execute([$lease_id]);
    $pdo->prepare("DELETE FROM leases WHERE id = ?")->execute([$lease_id]);

    if ($equipment_unit_id) {
        $pdo->prepare("UPDATE equipment_units SET status = 'available' WHERE id = ?")->execute([$equipment_unit_id]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Lease permanently deleted.']);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error deleting lease', 'error' => $e->getMessage()]);
}
