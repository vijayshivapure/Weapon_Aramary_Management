<?php
include "../config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $payload = [
        "id"                   => (int) ($_POST['id'] ?? 0),
        "date"                 => $_POST['date'] ?? '',
        "revolverRepairName"   => trim($_POST['revolverRepairName'] ?? ''),
        "buttNo"               => trim($_POST['buttNo'] ?? ''),
        "manufacturerNo"       => trim($_POST['manufacturerNo'] ?? ''),
        "departmentLocation"   => trim($_POST['departmentLocation'] ?? ''),
        "preservationReport"   => trim($_POST['preservationReport'] ?? ''),
        "quarterlyReport"      => trim($_POST['quarterlyReport'] ?? ''),
        "annualReport"         => trim($_POST['annualReport'] ?? ''),
        "remark"               => trim($_POST['remark'] ?? '')
    ];

    if ($payload['id'] <= 0 || $payload['date'] === '' || $payload['revolverRepairName'] === '') {
        $_SESSION['error_status'] = "Required fields missing!";
        header("Location: ../revolver_add_list.php");
        exit;
    }

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL            => $base_url . '/api/workshop/revolverReport/update',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 30
    ]);

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        $_SESSION['error_status'] = curl_error($curl);
        curl_close($curl);
        header("Location: ../revolver_add_list.php");
        exit;
    }

    curl_close($curl);

    $result = json_decode($response, true);

    if ($result && isset($result['code']) && $result['code'] == 200) {
        $_SESSION['success_status'] = "Revolver report updated successfully!";
    } else {
        $_SESSION['error_status'] = $result['message'] ?? "Update failed!";
    }

    header("Location: ../revolver_add_list.php");
    exit;
}

$_SESSION['error_status'] = "Invalid request!";
header("Location: ../revolver_add_list.php");
exit;
