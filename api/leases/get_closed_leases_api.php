<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php');

try {
    $stmt = $pdo->prepare("
        SELECT 
            l.id,
            l.customer_id,
            c.company_name AS customer_company_name,
            c.contact_name AS customer_contact_name,
            l.equipment_unit_id,
            eu.unit_number AS equipment_unit,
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
        WHERE l.status IN ('completed', 'cancelled')
        ORDER BY l.updated_at DESC
    ");

    $stmt->execute();
    $leases = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $leases
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error fetching closed leases: " . $e->getMessage()
    ]);
}
?>
