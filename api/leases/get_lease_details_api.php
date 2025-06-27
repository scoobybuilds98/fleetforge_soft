<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Missing or invalid lease ID."
    ]);
    exit;
}

$leaseId = $_GET['id'];

try {
    $stmt = $pdo->prepare("
        SELECT
  leases.*,
  customers.contact_name AS customer_name,
  equipment_units.unit_number AS equipment_unit,
  equipment_templates.name AS template_name
FROM leases
JOIN customers ON leases.customer_id = customers.id
JOIN equipment_units ON leases.equipment_unit_id = equipment_units.id
LEFT JOIN equipment_templates ON equipment_units.template_id = equipment_templates.id
WHERE leases.id = :id

    ");
    $stmt->execute([':id' => $leaseId]);
    $lease = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($lease) {
        echo json_encode([
            "success" => true,
            "data" => $lease
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Lease not found."
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error fetching lease details: " . $e->getMessage()
    ]);
}
?>
