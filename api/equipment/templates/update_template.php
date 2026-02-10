<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data || !isset($data['id']) || trim($data['name']) === '') {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }

    $stmt = $pdo->prepare("
        UPDATE equipment_templates SET
            name = :name,
            description = :description,
            category = :category,
            brand = :brand,
            model = :model,
            default_length_ft = :length,
            default_height_ft = :height,
            default_wheel_size = :wheel_size,
            default_tire_size = :tire_size,
            default_axle_count = :axle_count,
            default_ownership_type = :ownership,
            default_yard_location = :yard,
            default_notes = :notes,
            default_mvi_interval_days = :mvi_days,
            default_cvi_interval_days = :cvi_days,
            default_registration_interval_days = :reg_days,
            updated_at = :updated_at
        WHERE id = :id
    ");

    $stmt->execute([
        ':id'         => $data['id'],
        ':name'       => $data['name'],
        ':description'=> $data['description'] ?? null,
        ':category'   => $data['category'] ?? null,
        ':brand'      => $data['brand'] ?? null,
        ':model'      => $data['model'] ?? null,
        ':length'     => ($data['default_length_ft'] === '' ? null : $data['default_length_ft']),
        ':height'     => ($data['default_height_ft'] === '' ? null : $data['default_height_ft']),
        ':wheel_size' => $data['default_wheel_size'] ?? null,
        ':tire_size'  => $data['default_tire_size'] ?? null,
        ':axle_count' => ($data['default_axle_count'] === '' ? null : $data['default_axle_count']),
        ':ownership'  => ($data['default_ownership_type'] === '' ? null : $data['default_ownership_type']),
        ':yard'       => $data['default_yard_location'] ?? null,
        ':notes'      => $data['default_notes'] ?? null,
        ':mvi_days'   => ($data['default_mvi_interval_days'] === '' ? null : $data['default_mvi_interval_days']),
        ':cvi_days'   => ($data['default_cvi_interval_days'] === '' ? null : $data['default_cvi_interval_days']),
        ':reg_days'   => ($data['default_registration_interval_days'] === '' ? null : $data['default_registration_interval_days']),
        ':updated_at' => date('Y-m-d H:i:s')
    ]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
