<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $reservation_id = $input['reservation_id'] ?? null;

    if (!$reservation_id) {
        throw new Exception("Missing reservation_id.");
    }

    // Fetch reservation core data
    $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ?");
    $stmt->execute([$reservation_id]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$res) {
        throw new Exception("Reservation not found.");
    }

    // Fetch all associated units
    $units = [];
    $unitStmt = $pdo->prepare("
        SELECT ru.*, l.contract_number
        FROM reservation_units ru
        LEFT JOIN leases l ON l.id = ru.lease_id_linked
        WHERE ru.reservation_id = ?
    ");
    $unitStmt->execute([$reservation_id]);
    $rows = $unitStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $u) {
        $units[] = [
            'unit_id' => $u['equipment_unit_id'],
            'unit_number' => $u['unit_number_snapshot'],
            'template_name' => $u['template_name_snapshot'],
            'status_at_reservation' => $u['status_at_reservation'],
            'lease_id_linked' => $u['lease_id_linked'],
            'contract_number' => $u['contract_number'] ?? null,
            'entry_type' => $u['equipment_unit_id'] ? 'system' : 'manual'
        ];
    }

    echo json_encode([
        'success' => true,
        'reservation' => $res,
        'units' => $units
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
