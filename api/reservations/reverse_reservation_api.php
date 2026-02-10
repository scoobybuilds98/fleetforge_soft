<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents("php://input"), true);

    if (!$input || !isset($input['reservation_id'])) {
        throw new Exception("Missing reservation_id.");
    }

    $reservation_id = (int)$input['reservation_id'];
    $updated_by = $input['updated_by'] ?? 'admin';

    // Validate reservation
    $check = $pdo->prepare("SELECT status FROM reservations WHERE id = ?");
    $check->execute([$reservation_id]);
    $reservation = $check->fetch(PDO::FETCH_ASSOC);

    if (!$reservation) {
        throw new Exception("Reservation not found.");
    }

    if ($reservation['status'] === 'cancelled') {
        throw new Exception("Cannot reverse a cancelled reservation.");
    }

    if ($reservation['status'] === 'pending' || $reservation['status'] === 'confirmed') {
        throw new Exception("Reservation is not marked out yet.");
    }

    // Revert reservation status to 'confirmed'
    $update = $pdo->prepare("
        UPDATE reservations 
        SET status = 'confirmed', updated_by = :updated_by 
        WHERE id = :id
    ");
    $update->execute([
        ':updated_by' => $updated_by,
        ':id' => $reservation_id
    ]);

    // Get assigned equipment units
    $unitStmt = $pdo->prepare("
        SELECT equipment_unit_id 
        FROM reservation_units 
        WHERE reservation_id = ? AND equipment_unit_id IS NOT NULL
    ");
    $unitStmt->execute([$reservation_id]);
    $unit_ids = $unitStmt->fetchAll(PDO::FETCH_COLUMN);

    // Set each unit's status to 'reserved'
    $statusUpdate = $pdo->prepare("
        UPDATE equipment_units 
        SET status = 'reserved' 
        WHERE id = ?
    ");
    foreach ($unit_ids as $unit_id) {
        $statusUpdate->execute([$unit_id]);
    }

    echo json_encode(['success' => true, 'message' => 'Reservation reversed. Chassis marked as reserved.']);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
