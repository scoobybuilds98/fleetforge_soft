<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

$unitId = $_GET['unit_id'] ?? null;

if (!$unitId || !is_numeric($unitId)) {
    echo json_encode(["success" => false, "message" => "Missing or invalid unit ID"]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            leases.id AS lease_id,
            leases.contract_number,
            leases.start_date,
            leases.end_date,
            leases.status,
            customers.contact_name AS customer_name
        FROM leases
        JOIN customers ON leases.customer_id = customers.id
        WHERE leases.equipment_unit_id = ?
        ORDER BY leases.start_date DESC
    ");
    $stmt->execute([$unitId]);
    $leases = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $leases
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error fetching lease history: " . $e->getMessage()
    ]);
}
