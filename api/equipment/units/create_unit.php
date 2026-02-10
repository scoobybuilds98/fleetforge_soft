<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once $_SERVER['DOCUMENT_ROOT'] . '/fleetforge/includes/db.php';
header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data || empty($data['template_id']) || empty($data['unit_number'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO equipment_units (
        template_id, unit_number, vin, gps_device_id, tracking_provider,
        ownership_type, owner_company_id, yard_location,
        wheel_size, tire_size, axle_count, license_plate, license_state,
        cvi_expiry, registration_expiry, mvi_expiry, insurance_expiry,
        inspection_notes, notes, tags, mileage,
        registration_interval_days, cvi_interval_days, mvi_interval_days,
        `status`,
        created_at, updated_at
    ) VALUES (
        :template_id, :unit_number, :vin, :gps_device_id, :tracking_provider,
        :ownership_type, :owner_company_id, :yard_location,
        :wheel_size, :tire_size, :axle_count, :license_plate, :license_state,
        :cvi_expiry, :registration_expiry, :mvi_expiry, :insurance_expiry,
        :inspection_notes, :notes, :tags, :mileage,
        :registration_interval_days, :cvi_interval_days, :mvi_interval_days,
        :status,
        :created_at, :updated_at
    )");

    $stmt->execute([
        ':template_id' => $data['template_id'],
        ':unit_number' => $data['unit_number'],
        ':vin' => $data['vin'] ?? null,
        ':gps_device_id' => $data['gps_device_id'] ?? null,
        ':tracking_provider' => $data['tracking_provider'] ?? 'Samsara',
        ':ownership_type' => $data['ownership_type'] ?? null,
        ':owner_company_id' => ($data['owner_company_id'] === '' ? null : $data['owner_company_id']),
        ':yard_location' => $data['yard_location'] ?? null,
        ':wheel_size' => $data['wheel_size'] ?? null,
        ':tire_size' => $data['tire_size'] ?? null,
        ':axle_count' => ($data['axle_count'] === '' ? null : $data['axle_count']),
        ':license_plate' => $data['license_plate'] ?? null,
        ':license_state' => $data['license_state'] ?? null,
        ':cvi_expiry' => ($data['cvi_expiry'] === '' ? null : $data['cvi_expiry']),
        ':registration_expiry' => ($data['registration_expiry'] === '' ? null : $data['registration_expiry']),
        ':mvi_expiry' => ($data['mvi_expiry'] === '' ? null : $data['mvi_expiry']),
        ':insurance_expiry' => ($data['insurance_expiry'] === '' ? null : $data['insurance_expiry']),
        ':inspection_notes' => $data['inspection_notes'] ?? null,
        ':notes' => $data['notes'] ?? null,
        ':tags' => isset($data['tags']) ? json_encode($data['tags']) : null,
        ':mileage' => isset($data['mileage']) ? (int)$data['mileage'] : 0,
        ':registration_interval_days' => ($data['registration_interval_days'] === '' ? null : $data['registration_interval_days']),
        ':cvi_interval_days' => ($data['cvi_interval_days'] === '' ? null : $data['cvi_interval_days']),
        ':mvi_interval_days' => ($data['mvi_interval_days'] === '' ? null : $data['mvi_interval_days']),
        ':status' => $data['status'] ?? 'available',
        ':created_at' => date('Y-m-d H:i:s'),
        ':updated_at' => date('Y-m-d H:i:s')
    ]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
