<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

$customerId = $_GET['customer_id'] ?? null;

if (!$customerId) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT 
        h.*,
        l.contract_number,
        eu.unit_number,
        et.name AS equipment_type
    FROM customer_rate_history h
    LEFT JOIN leases l ON h.lease_id = l.id
    LEFT JOIN equipment_units eu ON l.equipment_unit_id = eu.id
    LEFT JOIN equipment_templates et ON eu.template_id = et.id
    WHERE h.customer_id = ?
    ORDER BY h.created_at DESC
");

$stmt->execute([$customerId]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($history);
