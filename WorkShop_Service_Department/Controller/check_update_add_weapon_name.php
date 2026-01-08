<?php
include "../config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Allow only POST + correct submit button
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_material'])) {

    // ✅ Collect & sanitize inputs
    $id = $_POST['id'] ?? '';
    $weapon_name = $_POST['weapon_name'] ?? '';
    $weapon_type = $_POST['weapon_type'] ?? '';
    $status_name = $_POST['status_name'] ?? '';

    // -------------------- Spare Parts --------------------
    $spare_parts_json = $_POST['spare_parts_json'] ?? '[]';
    $spare_parts_array = json_decode($spare_parts_json, true);



    // ✅ Payload (CLEAN & CONSISTENT)
    $payload = [
        "id" => (int)$id,
        "weaponName" => $weapon_name,
        "weaponType" => $weapon_type,
        "weaponId" => (int)$id,
        "status" => $status_name,
        "spareParts" => $spare_parts_array
    ];

    // ✅ cURL API Call
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'http://localhost:8080/api/workshop/update',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 10
    ]);

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        $_SESSION['error_status'] = "API Connection Error!";
        curl_close($curl);
        header("Location: ../add_weapon_index.php");
        exit;
    }

    curl_close($curl);

    $data = json_decode($response, true);

    // ✅ API response handling (same as spare part)
    if (isset($data['code']) && $data['code'] == 200) {
        $_SESSION['success_status'] = "Weapon updated successfully!";
    } else {
        $_SESSION['error_status'] =
            $data['message'] ?? "Failed to update weapon!";
    }

    header("Location: ../add_weapon_index.php");
    exit;
}

// ❌ Invalid access
$_SESSION['error_status'] = "Invalid request!";
header("Location: ../add_weapon_index.php");
exit;
