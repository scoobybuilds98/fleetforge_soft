<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input || !isset($input['reservation_id'])) {
        throw new Exception("Missing reservation_id.");
    }

    $reservation_id = (int)$input['reservation_id'];

    // Check if reservation exists
    $check = $pdo->prepare("SELECT id, status FROM reservations WHERE id = ?");
    $check->execute([$reservation_id]);
    $reservation = $check->fetch(PDO::FETCH_ASSOC);

    if (!$reservation) {
        throw new Exception("Reservation not found.");
    }

    if (in_array($reservation['status'], ['completed', 'cancelled'])) {
        throw new Exception("Cannot delete a completed or cancelled reservation.");
    }

    // Delete reservation (cascade will delete from reservation_units)
    $delete = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
    $delete->execute([$reservation_id]);

    echo json_encode(['success' => true, 'message' => 'Reservation deleted successfully.']);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
