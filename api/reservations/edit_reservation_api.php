<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input || !isset($input['reservation_id'])) {
        throw new Exception("Missing reservation ID.");
    }

    $reservation_id = (int)$input['reservation_id'];
    $customer_id = $input['customer_id'] ?? null;
    $contact_name = trim($input['contact_name'] ?? '');
    $company_name = trim($input['company_name'] ?? '');
    $pickup_date = $input['pickup_date'] ?? null;
    $yard_location = $input['yard_location'] ?? null;
    $quantity = (int)($input['quantity'] ?? 0);
    $priority = $input['priority'] ?? 'medium';
    $notes = trim($input['notes'] ?? '');
    $internal_notes = trim($input['internal_notes'] ?? '');
    $unit_ids = $input['unit_ids'] ?? [];
    $manual_units = $input['manual_units'] ?? [];
    $updated_by = $input['updated_by'] ?? 'admin';

    $total_units = count($unit_ids) + count($manual_units);
    if ($quantity !== $total_units) {
        throw new Exception("Quantity does not match the number of selected units.");
    }

    if (!$pickup_date || !$customer_id || !$contact_name || !$company_name) {
        throw new Exception("Missing required fields.");
    }

    // Check for existing reservation
    $checkStmt = $pdo->prepare("SELECT id FROM reservations WHERE id = ?");
    $checkStmt->execute([$reservation_id]);
    if (!$checkStmt->fetch()) {
        throw new Exception("Reservation not found.");
    }

    // --- Conflict checks ---
    foreach ($unit_ids as $unit_id) {
        $check = $pdo->prepare("
            SELECT r.pickup_date
            FROM reservation_units ru
            JOIN reservations r ON r.id = ru.reservation_id
            WHERE ru.equipment_unit_id = ? AND r.status IN ('pending', 'confirmed') AND ru.reservation_id != ?
            LIMIT 1
        ");
        $check->execute([$unit_id, $reservation_id]);
        if ($c = $check->fetch()) {
            throw new Exception("Unit ID $unit_id is already reserved for pickup on " . $c['pickup_date']);
        }
    }

    foreach ($manual_units as $unitNumber) {
        $check = $pdo->prepare("
            SELECT r.pickup_date
            FROM reservation_units ru
            JOIN reservations r ON r.id = ru.reservation_id
            WHERE ru.unit_number_snapshot = ? AND r.status IN ('pending', 'confirmed') AND ru.reservation_id != ?
            LIMIT 1
        ");
        $check->execute([$unitNumber, $reservation_id]);
        if ($c = $check->fetch()) {
            throw new Exception("Manual unit '$unitNumber' is already reserved for pickup on " . $c['pickup_date']);
        }
    }

    // --- Update reservation record ---
    $update = $pdo->prepare("
        UPDATE reservations SET
            customer_id = :customer_id,
            contact_name = :contact_name,
            company_name = :company_name,
            quantity = :quantity,
            pickup_date = :pickup_date,
            yard_location = :yard_location,
            priority = :priority,
            notes = :notes,
            internal_notes = :internal_notes,
            updated_by = :updated_by
        WHERE id = :reservation_id
    ");
    $update->execute([
        ':customer_id' => $customer_id,
        ':contact_name' => $contact_name,
        ':company_name' => $company_name,
        ':quantity' => $quantity,
        ':pickup_date' => $pickup_date,
        ':yard_location' => $yard_location,
        ':priority' => $priority,
        ':notes' => $notes,
        ':internal_notes' => $internal_notes,
        ':updated_by' => $updated_by,
        ':reservation_id' => $reservation_id
    ]);

    // --- Clear existing units ---
    $pdo->prepare("DELETE FROM reservation_units WHERE reservation_id = ?")->execute([$reservation_id]);

    // --- Re-insert unit links ---
    $unitStmt = $pdo->prepare("
        INSERT INTO reservation_units (
            reservation_id, equipment_unit_id, unit_number_snapshot,
            template_name_snapshot, status_at_reservation, lease_id_linked
        ) VALUES (
            :reservation_id, :equipment_unit_id, :unit_number_snapshot,
            :template_name_snapshot, :status_at_reservation, :lease_id_linked
        )
    ");

    foreach ($unit_ids as $unit_id) {
        $unitQuery = $pdo->prepare("
            SELECT eu.unit_number, eu.status, et.name AS template_name,
                   (SELECT id FROM leases WHERE equipment_unit_id = eu.id AND status = 'active' LIMIT 1) AS lease_id
            FROM equipment_units eu
            LEFT JOIN equipment_templates et ON eu.template_id = et.id
            WHERE eu.id = ?
        ");
        $unitQuery->execute([$unit_id]);
        $unit = $unitQuery->fetch(PDO::FETCH_ASSOC);

        if ($unit) {
            $unitStmt->execute([
                ':reservation_id' => $reservation_id,
                ':equipment_unit_id' => $unit_id,
                ':unit_number_snapshot' => $unit['unit_number'],
                ':template_name_snapshot' => $unit['template_name'],
                ':status_at_reservation' => $unit['status'],
                ':lease_id_linked' => $unit['lease_id']
            ]);
        }
    }

    foreach ($manual_units as $unitNumber) {
        $pdo->prepare("
            INSERT INTO reservation_units (
                reservation_id, equipment_unit_id, unit_number_snapshot,
                template_name_snapshot, status_at_reservation, lease_id_linked
            ) VALUES (?, NULL, ?, NULL, NULL, NULL)
        ")->execute([$reservation_id, $unitNumber]);
    }

    echo json_encode(['success' => true, 'message' => 'Reservation updated successfully.']);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
