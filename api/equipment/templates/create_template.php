<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
$data = json_decode(file_get_contents("php://input"), true) ?? [];

    if (!$data || empty($data['name'])) {
        throw new Exception("Missing required field: name");
    }

    $stmt = $pdo->prepare("
        INSERT INTO equipment_templates (
            name, description, category, brand, model,
            default_length_ft, default_height_ft,
            default_wheel_size, default_tire_size, default_axle_count,
            default_ownership_type, default_yard_location, default_notes,
            default_mvi_interval_days, default_cvi_interval_days, default_registration_interval_days,
            created_at, updated_at
        ) VALUES (
            :name, :description, :category, :brand, :model,
            :length, :height, :wheel_size, :tire_size, :axle_count,
            :ownership, :yard, :notes,
            :mvi_days, :cvi_days, :reg_days,
            :created_at, :updated_at
        )
    ");

$stmt->execute([
    ':name'        => $data['name'],
    ':description' => $data['description'] ?? null,
    ':category'    => $data['category'] ?? null,
    ':brand'       => $data['brand'] ?? null,
    ':model'       => $data['model'] ?? null,
    ':length'      => ($data['default_length_ft'] === '' ? null : $data['default_length_ft']),
    ':height'      => ($data['default_height_ft'] === '' ? null : $data['default_height_ft']),
    ':wheel_size'  => $data['default_wheel_size'] ?? null,
    ':tire_size'   => $data['default_tire_size'] ?? null,
    ':axle_count'  => ($data['default_axle_count'] === '' ? null : $data['default_axle_count']),
    ':ownership'   => ($data['default_ownership_type'] === '' ? null : $data['default_ownership_type']),
    ':yard'        => $data['default_yard_location'] ?? null,
    ':notes'       => $data['default_notes'] ?? null,
    ':mvi_days'    => ($data['default_mvi_interval_days'] === '' ? null : $data['default_mvi_interval_days']),
    ':cvi_days'    => ($data['default_cvi_interval_days'] === '' ? null : $data['default_cvi_interval_days']),
    ':reg_days'    => ($data['default_registration_interval_days'] === '' ? null : $data['default_registration_interval_days']),
    ':created_at'  => date('Y-m-d H:i:s'),
    ':updated_at'  => date('Y-m-d H:i:s')
]);


    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
