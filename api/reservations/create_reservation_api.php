<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['mode'])) {
        throw new Exception("Invalid input or missing reservation mode.");
    }

    $mode = $input['mode'];
    $created_by = $input['created_by'] ?? 'admin';

    $pickup_date = $input['pickup_date'] ?? null;
    $yard_location = $input['yard_location'] ?? null;
    $notes = $input['notes'] ?? null;
    $internal_notes = $input['internal_notes'] ?? null;
    $purpose = $input['purpose'] ?? null;
    $priority = $input['priority'] ?? 'medium';

    if (!$pickup_date) {
        throw new Exception("Pickup date is required.");
    }

    if ($mode === 'existing') {
        $customer_id = $input['customer_id'];
        $unit_ids = $input['unit_ids'] ?? [];
        $manual_units = $input['manual_units'] ?? [];
        $quantity = (int)($input['quantity'] ?? 0);
        $total_units = count($unit_ids) + count($manual_units);

        if (!$customer_id || $quantity !== $total_units) {
            throw new Exception("Customer ID missing or quantity mismatch.");
        }

        // Conflict checks
        foreach ($unit_ids as $unit_id) {
            $conflict = $pdo->prepare("
                SELECT r.pickup_date FROM reservation_units ru
                JOIN reservations r ON r.id = ru.reservation_id
                WHERE ru.equipment_unit_id = ? AND r.status IN ('pending', 'confirmed')
                LIMIT 1
            ");
            $conflict->execute([$unit_id]);
            if ($c = $conflict->fetch()) {
                throw new Exception("Unit ID $unit_id already reserved for pickup on " . $c['pickup_date']);
            }
        }

        foreach ($manual_units as $unitNumber) {
            $conflict = $pdo->prepare("
                SELECT r.pickup_date FROM reservation_units ru
                JOIN reservations r ON r.id = ru.reservation_id
                WHERE ru.unit_number_snapshot = ? AND r.status IN ('pending', 'confirmed')
                LIMIT 1
            ");
            $conflict->execute([$unitNumber]);
            if ($c = $conflict->fetch()) {
                throw new Exception("Manual unit '$unitNumber' already reserved for pickup on " . $c['pickup_date']);
            }
        }

        // Get snapshot of contact + company
        $snap = $pdo->prepare("SELECT contact_name, company_name FROM customers WHERE id = ?");
        $snap->execute([$customer_id]);
        $cust = $snap->fetch(PDO::FETCH_ASSOC);
        $contact_name = $cust['contact_name'] ?? '';
        $company_name = $cust['company_name'] ?? '';

        // Insert reservation
        $insert = $pdo->prepare("
            INSERT INTO reservations (
                status, contact_name, company_name, customer_id, quantity,
                pickup_date, yard_location, notes, internal_notes, purpose,
                priority, created_by, updated_by
            ) VALUES (
                'confirmed', :contact_name, :company_name, :customer_id, :quantity,
                :pickup_date, :yard_location, :notes, :internal_notes, :purpose,
                :priority, :created_by, :created_by
            )
        ");
        $insert->execute([
            ':contact_name' => $contact_name,
            ':company_name' => $company_name,
            ':customer_id' => $customer_id,
            ':quantity' => $quantity,
            ':pickup_date' => $pickup_date,
            ':yard_location' => $yard_location,
            ':notes' => $notes,
            ':internal_notes' => $internal_notes,
            ':purpose' => $purpose,
            ':priority' => $priority,
            ':created_by' => $created_by
        ]);

        $reservation_id = $pdo->lastInsertId();

        // Insert dropdown units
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

            if (!$unit) {
                throw new Exception("Could not fetch details for unit ID $unit_id.");
            }

            $insertUnit = $pdo->prepare("
                INSERT INTO reservation_units (
                    reservation_id, equipment_unit_id, unit_number_snapshot,
                    template_name_snapshot, status_at_reservation, lease_id_linked
                ) VALUES (?, ?, ?, ?, ?, ?)
            ");
            $insertUnit->execute([
                $reservation_id,
                $unit_id,
                $unit['unit_number'],
                $unit['template_name'],
                $unit['status'],
                $unit['lease_id']
            ]);
        }

        // Insert manual units
        foreach ($manual_units as $unitNumber) {
            $pdo->prepare("
                INSERT INTO reservation_units (
                    reservation_id, equipment_unit_id, unit_number_snapshot,
                    template_name_snapshot, status_at_reservation, lease_id_linked
                ) VALUES (?, NULL, ?, NULL, NULL, NULL)
            ")->execute([$reservation_id, $unitNumber]);
        }

        echo json_encode(['success' => true, 'message' => 'Reservation created.']);
        exit;
    }

    // Manual mode
    elseif ($mode === 'manual') {
        $manual_units = $input['manual_units'] ?? [];
        $quantity = (int)($input['quantity'] ?? 0);

        if (empty($manual_units) || $quantity !== count($manual_units)) {
            throw new Exception("Quantity and manual units must match.");
        }

        foreach ($manual_units as $unitNumber) {
            $check = $pdo->prepare("
                SELECT r.pickup_date FROM reservation_units ru
                JOIN reservations r ON r.id = ru.reservation_id
                WHERE ru.unit_number_snapshot = ? AND r.status IN ('pending', 'confirmed')
                LIMIT 1
            ");
            $check->execute([$unitNumber]);
            if ($c = $check->fetch()) {
                throw new Exception("Unit '$unitNumber' already reserved for pickup on " . $c['pickup_date']);
            }
        }

        $insert = $pdo->prepare("
            INSERT INTO reservations (
                status, contact_name, company_name, customer_id, quantity,
                pickup_date, yard_location, notes, internal_notes, purpose,
                priority, created_by, updated_by
            ) VALUES (
                'confirmed', :contact_name, :company_name, NULL, :quantity,
                :pickup_date, :yard_location, :notes, :internal_notes, :purpose,
                :priority, :created_by, :created_by
            )
        ");
        $insert->execute([
            ':contact_name' => $input['contact_name'] ?? '',
            ':company_name' => $input['company_name'] ?? '',
            ':quantity' => $quantity,
            ':pickup_date' => $pickup_date,
            ':yard_location' => $yard_location,
            ':notes' => $notes,
            ':internal_notes' => $internal_notes,
            ':purpose' => $purpose,
            ':priority' => $priority,
            ':created_by' => $created_by
        ]);

        $reservation_id = $pdo->lastInsertId();

        foreach ($manual_units as $unitNumber) {
            $pdo->prepare("
                INSERT INTO reservation_units (
                    reservation_id, equipment_unit_id, unit_number_snapshot,
                    template_name_snapshot, status_at_reservation, lease_id_linked
                ) VALUES (?, NULL, ?, NULL, NULL, NULL)
            ")->execute([$reservation_id, $unitNumber]);
        }

        echo json_encode(['success' => true, 'message' => 'Manual reservation created.']);
        exit;
    }

    else {
        throw new Exception("Unknown reservation mode.");
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
