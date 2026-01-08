<?php
include '../config.php';


// ✅ Check if form is submitted (CORRECT WAY)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1️⃣ Collect Form Data
    $revolverName = $_POST['revolver_name'] ?? '';
    $status       = $_POST['status_name'] ?? 'Inactive';

    // ✅ FIX: define action properly
    $action = "Install";

    // 2️⃣ Prepare JSON payload
    $postData = json_encode([
        "revolverRepairName" => $revolverName,
        "status"             => $status,
        "action"             => $action
    ]);

    // 3️⃣ Initialize cURL
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL            => 'http://localhost:8080/api/revolver-repair-depart/create',

        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    // 4️⃣ Handle cURL Error
    if ($err) {
        $_SESSION['error_status'] = "cURL Error: " . $err;
        header("Location: ../revolver_repair_index.php");
        exit;
    }

    // 5️⃣ Handle API Response
    $result = json_decode($response, true);

    if (isset($result['code']) && in_array($result['code'], [200, 201])) {
        $_SESSION['success_status'] = "Revolver Repair Name added successfully!";
    } else {
        $_SESSION['error_status'] =
            $result['message'] ?? "Failed to add Revolver Repair Name!";
    }

    // 6️⃣ Redirect after processing
    header("Location: ../revolver_repair_index.php");
    exit;
} else {
    $_SESSION['error_status'] = "Invalid request!";
    header("Location: ../revolver_repair_index.php");
    exit;
}
