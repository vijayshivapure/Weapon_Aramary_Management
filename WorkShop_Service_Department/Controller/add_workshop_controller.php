<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_weapon'])) {

    // 1️⃣ Collect & sanitize form data
    $weaponName = trim($_POST['weapon_name'] ?? '');
    $weaponType = trim($_POST['weapon_type'] ?? '');
    $status     = trim($_POST['status_name'] ?? 'Inactive');

    // 2️⃣ Basic validation
    if ($weaponName === '' || $weaponType === '') {
        $_SESSION['error_status'] = "Weapon name and weapon type are required!";
        header("Location: ../add_weapon_index.php");
        exit;
    }

    // 3️⃣ Spare parts JSON
    $sparePartsJson  = $_POST['spare_parts_json'] ?? '[]';
    $sparePartsArray = json_decode($sparePartsJson, true);

    if (!is_array($sparePartsArray)) {
        $sparePartsArray = [];
    }

    // 4️⃣ Prepare payload (MATCH BACKEND)
    $data = [
        "weaponName" => $weaponName,
        "weaponType" => $weaponType,
        "status"     => $status,
        "spareParts" => $sparePartsArray
    ];

    // 5️⃣ cURL API Call
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => rtrim($base_url, '/') . '/api/workshop/add',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => json_encode($data),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 15
    ]);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    // 6️⃣ Decode response
    $result = json_decode($response, true);

    // 7️⃣ Handle response (same logic as spare part)
    if (($httpCode == 200 || $httpCode == 201) && isset($result['code'])) {
        $_SESSION['success_status'] = "Weapon added successfully!";
        header("Location: ../add_weapon_index.php");
        exit;
    }

    $_SESSION['error_status'] = $result['message'] ?? "Failed to add weapon!";
    header("Location: ../add_weapon_index.php");
    exit;
}

// ❌ Invalid access
$_SESSION['error_status'] = "Invalid request!";
header("Location: ../add_weapon_index.php");
exit;
