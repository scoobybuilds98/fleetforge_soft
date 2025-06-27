<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT eu.*, et.name AS template_name
        FROM equipment_units eu
        LEFT JOIN equipment_templates et ON eu.template_id = et.id
        ORDER BY eu.created_at DESC
    ");

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'units' => $results]); // ✅ fix here
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
