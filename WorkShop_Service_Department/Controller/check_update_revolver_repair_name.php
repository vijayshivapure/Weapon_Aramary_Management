<?php
include '../config.php';


// ===================== CHECK REQUEST =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -------------------- Collect Form Data --------------------
    $id           = $_POST['id'] ?? '';
    $revolverName = trim($_POST['revolver_name'] ?? '');
    $status       = $_POST['status_name'] ?? '';

    // -------------------- Validation --------------------
    if (empty($id) || empty($revolverName) || empty($status)) {
        $_SESSION['error_status'] = "All fields are required!";
        header("Location: ../revolver_repair_index.php");
        exit();
    }

    // -------------------- Prepare Payload --------------------
    $data = [
        "id"                 => (int)$id,
        "revolverRepairName" => $revolverName,
        "status"             => $status
    ];

    $json_data = json_encode($data);

    // -------------------- cURL Call --------------------
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $base_url . '/api/revolver-repair-depart/update',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $json_data,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ]);

    $response = curl_exec($curl);
    $error    = curl_error($curl);
    curl_close($curl);

    // -------------------- Handle cURL Error --------------------
    if ($error) {
        $_SESSION['error_status'] = "cURL Error: " . $error;
        header("Location: ../revolver_repair_index.php");
        exit();
    }

    // -------------------- Decode API Response --------------------
    $json_response = json_decode($response, true);

    if (!empty($json_response) && isset($json_response['code']) && $json_response['code'] == 200) {
        $_SESSION['success_status'] = "Revolver Repair Name updated successfully!";
    } else {
        $_SESSION['error_status'] =
            $json_response['message'] ?? "Update failed!";
    }

    header("Location: ../revolver_repair_index.php");
    exit();
} else {
    $_SESSION['error_status'] = "Invalid request!";
    header("Location: ../revolver_repair_index.php");
    exit();
}
