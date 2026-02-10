

<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

try {
    $includeInactive = isset($_GET['include_inactive']) && $_GET['include_inactive'] === 'true';

$sql = "
    SELECT 
        eu.id,
        eu.unit_number,
        eu.vin,
        eu.status,
        eu.yard_location,
        eu.ownership_type,
        eu.mileage,
        eu.tags,
        et.name AS template_name,
        (
            SELECT l.id
            FROM leases l
            WHERE l.equipment_unit_id = eu.id AND l.status IN ('active', 'pending')
            ORDER BY l.created_at DESC
            LIMIT 1
        ) AS lease_id,
        (
            SELECT l.contract_number
            FROM leases l
            WHERE l.equipment_unit_id = eu.id AND l.status IN ('active', 'pending')
            ORDER BY l.created_at DESC
            LIMIT 1
        ) AS lease_contract_number
    FROM equipment_units eu
    LEFT JOIN equipment_templates et ON eu.template_id = et.id
";


if (!$includeInactive) {
    $sql .= " WHERE eu.status != 'inactive'";
}

$sql .= " ORDER BY eu.created_at DESC";


    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $units = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'units' => $units
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Error fetching equipment units: ' . $e->getMessage()
    ]);
}
