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

            -- Equipment unit fields
            equipment_units.vin AS unit_vin,
            equipment_units.axle_count AS unit_axle_count,
            equipment_units.wheel_size AS unit_wheel_size,
            equipment_units.tire_size AS unit_tire_size,
            equipment_units.tracking_provider AS unit_tracking_provider,
            equipment_units.ownership_type AS unit_ownership_type,

            -- Equipment template fields
            equipment_templates.name AS template_name,
            equipment_templates.default_axle_count AS template_axle_count,
            equipment_templates.default_wheel_size AS template_wheel_size,
            equipment_templates.default_tire_size AS template_tire_size,
            equipment_templates.default_tracking_provider AS template_tracking_provider,
            equipment_templates.default_ownership_type AS template_ownership_type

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
