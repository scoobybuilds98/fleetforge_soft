<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

// Validate customer ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Missing or invalid customer ID."
    ]);
    exit;
}

$customerId = $_GET['id'];

try {
    $stmt = $pdo->prepare("
        SELECT 
            l.contract_number,
            l.unit_number_snapshot,
            l.template_name_snapshot,
            eu.unit_number AS equipment_unit,
            et.name AS template_name,
            l.start_date,
            l.end_date,
            l.daily_rate,
            l.weekly_rate,
            l.monthly_rate,
            l.estimated_mileage_rate,
            l.rate_notes
        FROM leases l
        LEFT JOIN equipment_units eu ON l.equipment_unit_id = eu.id
        LEFT JOIN equipment_templates et ON eu.template_id = et.id
        WHERE l.customer_id = :customer_id
        ORDER BY l.created_at DESC
    ");
    $stmt->execute([':customer_id' => $customerId]);
    $rates = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $rates
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error retrieving custom lease rates: " . $e->getMessage()
    ]);
}
?>
