<?php
include "../config/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $weaponName = isset($_POST['weaponName']) ? trim($_POST['weaponName']) : '';
    $status = isset($_POST['status_name']) ? trim($_POST['status_name']) : '';

    if ($id <= 0 || empty($weaponName) || empty($status)) {
        $_SESSION['error_status'] = "Invalid form submission!";
        header("Location: ../pages/update_short_weapon.php?id_no=" . base64_encode($id));
        exit;
    }

    // Prepare payload for API
    $payload = json_encode([
        "id" => $id,
        "weaponName" => $weaponName,
        "status" => $status
    ]);

    // Initialize cURL
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/shot-weapon/update',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        $_SESSION['error_status'] = "cURL Error: " . $err;
        header("Location: ../pages/update_short_weapon.php?id_no=" . base64_encode($id));
        exit;
    }

    $result = json_decode($response, true);

    if (isset($result['status']) && $result['status'] == 'success') {
        $_SESSION['success_status'] = "Weapon updated successfully!";
        header("Location: ../view/add_short_weapon_report.php");
        exit;
    } else {
        $message = $result['message'] ?? 'Update failed!';
        $_SESSION['error_status'] = $message;
        header("Location: ../view/add_short_weapon_report.php?id_no=" . base64_encode($id));
        exit;
    }

} else {
    // If not POST request, redirect to list
    header("Location: ../view/add_short_weapon_report.php");
    exit;
}
