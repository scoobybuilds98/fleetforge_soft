<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents("php://input"), true);
    if (!$input || !isset($input['customer_id'])) {
        throw new Exception("Missing customer_id.");
    }

    $customer_id = (int)$input['customer_id'];

    $stmt = $pdo->prepare("
        SELECT 
            eu.id AS unit_id,
            eu.unit_number,
            et.name AS template_name,
            l.id AS lease_id,
            l.contract_number
        FROM leases l
        JOIN equipment_units eu ON eu.id = l.equipment_unit_id
        LEFT JOIN equipment_templates et ON et.id = eu.template_id
        WHERE l.customer_id = :customer_id
          AND l.status IN ('active', 'pending')
    ");
    $stmt->execute([':customer_id' => $customer_id]);
    $units = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $final = [];

    foreach ($units as $u) {
        $unitId = $u['unit_id'];

        $reserved = $pdo->prepare("
            SELECT r.pickup_date
            FROM reservation_units ru
            JOIN reservations r ON r.id = ru.reservation_id
            WHERE ru.equipment_unit_id = ? AND r.status IN ('pending', 'confirmed')
            ORDER BY r.pickup_date ASC LIMIT 1
        ");
        $reserved->execute([$unitId]);
        $conflict = $reserved->fetch(PDO::FETCH_ASSOC);

        $label = "{$u['unit_number']} - {$u['template_name']} - {$u['contract_number']}";
        $disabled = false;
        if ($conflict) {
            $label .= " (already reserved for pickup on {$conflict['pickup_date']})";
            $disabled = true;
        }

        $final[] = [
            'unit_id' => $unitId,
            'unit_number' => $u['unit_number'],
            'template_name' => $u['template_name'],
            'lease_id' => $u['lease_id'],
            'contract_number' => $u['contract_number'],
            'pickup_date' => $conflict['pickup_date'] ?? null,
            'label' => $label,
            'disabled' => $disabled
        ];
    }

    echo json_encode(['success' => true, 'units' => $final]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
