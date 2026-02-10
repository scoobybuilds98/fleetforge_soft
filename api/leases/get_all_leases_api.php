<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

$customerId = $_GET['id'] ?? null;

try {
    $sql = "
    SELECT 
        l.id,
        l.contract_number,
        l.customer_id,
        c.company_name AS customer_company_name,
        c.contact_name AS customer_contact_name,
        l.company_name_snapshot,
        l.customer_name_snapshot,
        l.equipment_unit_id,
        eu.unit_number,
        l.unit_number_snapshot,
        et.name AS template_name,
        l.template_name_snapshot,
        l.start_date,
        l.end_date,
        l.status,
        l.daily_rate,
        l.weekly_rate,
        l.monthly_rate,
        l.rate_notes,
        l.estimated_mileage,
        l.actual_mileage,
        l.estimated_mileage_rate,
        l.estimated_mileage_charge,
        l.actual_mileage_charge,
        l.early_return_credit,
        l.late_return_penalty,
        l.manual_adjustments,
        l.insurance_opt_in,
        l.insurance_cost,
        l.warranty_opt_in,
        l.warranty_cost,
        l.total_estimated_charge,
        l.final_total_charge,
        l.notes,
        l.contract_file,
        l.inspection_in_file,
        l.inspection_out_file,
        l.created_by,
        l.updated_by,
        l.created_at,
        l.updated_at
    FROM leases l
    LEFT JOIN customers c ON l.customer_id = c.id
    LEFT JOIN equipment_units eu ON l.equipment_unit_id = eu.id
    LEFT JOIN equipment_templates et ON eu.template_id = et.id
";

    if ($customerId) {
        $sql .= " WHERE l.customer_id = :id ORDER BY l.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $customerId]);
    } else {
        $sql .= " ORDER BY l.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }

    $leases = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Group by status
    $open = [];
    $closed = [];
    $deleted = [];

foreach ($leases as $lease) {
    // Inject fallback values for display
    $lease['customer_contact_name'] = $lease['customer_contact_name'] ?? $lease['customer_name_snapshot'];
    $lease['customer_company_name'] = $lease['customer_company_name'] ?? $lease['company_name_snapshot'];
    $lease['unit_number'] = $lease['unit_number'] ?? $lease['unit_number_snapshot'];
    $lease['template_name'] = $lease['template_name'] ?? $lease['template_name_snapshot'];

    switch ($lease['status']) {
        case 'active':
        case 'pending':
            $open[] = $lease;
            break;
        case 'completed':
        case 'cancelled':
            $closed[] = $lease;
            break;
        case 'deleted':
            $deleted[] = $lease;
            break;
    }
}


    echo json_encode([
        "success" => true,
        "open" => $open,
        "closed" => $closed,
        "deleted" => $deleted
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error fetching leases: " . $e->getMessage()
    ]);
}
