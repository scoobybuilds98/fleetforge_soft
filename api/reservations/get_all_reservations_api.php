<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

$filter = $_GET['filter'] ?? 'in';

try {
    $where = "";
    if ($filter === 'in') {
        $where = "WHERE r.status IN ('pending', 'confirmed')";
    } elseif ($filter === 'out') {
        $where = "WHERE r.status = 'completed'";
    }

    $stmt = $pdo->prepare("
        SELECT r.*, c.company_name AS customer_company
        FROM reservations r
        LEFT JOIN customers c ON r.customer_id = c.id
        $where
        ORDER BY r.pickup_date ASC
    ");
    $stmt->execute();
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $results = [];

    foreach ($reservations as $r) {
        $reservation_id = $r['id'];

        // Get all units for this reservation
        $unitStmt = $pdo->prepare("
            SELECT ru.unit_number_snapshot, ru.template_name_snapshot, ru.lease_id_linked,
                   l.contract_number
            FROM reservation_units ru
            LEFT JOIN leases l ON l.id = ru.lease_id_linked
            WHERE ru.reservation_id = ?
        ");
        $unitStmt->execute([$reservation_id]);
        $unitRows = $unitStmt->fetchAll(PDO::FETCH_ASSOC);

        // Combine unit text
        $unitList = [];
        foreach ($unitRows as $u) {
            $unitText = $u['unit_number_snapshot'];
            if (!empty($u['template_name_snapshot'])) {
                $unitText .= " (" . $u['template_name_snapshot'];
                if (!empty($u['contract_number'])) {
                    $unitText .= " - Lease #" . $u['contract_number'];
                }
                $unitText .= ")";
            }
            $unitList[] = $unitText;
        }

        $r['units'] = implode(', ', $unitList);
        $results[] = $r;
    }

    echo json_encode(['success' => true, 'data' => $results]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
