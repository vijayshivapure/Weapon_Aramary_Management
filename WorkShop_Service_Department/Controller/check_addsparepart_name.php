<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_sparepart'])) {

    $sparePartName = trim($_POST['spare_part_name'] ?? '');
    $weaponName    = trim($_POST['weapon_name'] ?? '');
    $weaponType    = trim($_POST['weapon_type'] ?? '');
    $status        = trim($_POST['status_name'] ?? '');

    if ($sparePartName === '' || $weaponType === '' || $status === '') {
        $_SESSION['error_status'] = "All fields are required!";
        header("Location: ../add_sparepart_name.php");
        exit;
    }

    $data = [
        "sparePartName" => $sparePartName,
        "weaponName"    => $weaponName,
        "weaponType"    => $weaponType,
        "status"        => $status
    ];

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'http://localhost:8080/api/workshop/sparepart/create',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => json_encode($data),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    ]);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    $result = json_decode($response, true);

    if ($httpCode == 200 && isset($result['code']) && $result['code'] == 200) {
        $_SESSION['success_status'] = "Spare part added successfully!";
        header("Location: ../add_sparepart_report.php");
        exit;
    }

    $_SESSION['error_status'] = $result['message'] ?? "Failed to save spare part!";
    header("Location: ../add_sparepart_name.php");
    exit;
}

$_SESSION['error_status'] = "Invalid request!";
header("Location: ../add_sparepart_name.php");
exit;
