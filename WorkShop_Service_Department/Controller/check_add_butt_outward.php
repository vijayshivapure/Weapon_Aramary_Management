<?php
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date = $_POST['date'];
    $buttrequestno = $_POST['buttrequestno'];
    $remark = $_POST['remark'];
    $weaponId = $_POST['weaponId'];
    $weaponName = $_POST['weaponName'];
    $returnQTY = $_POST['returnQTY'];
    $received_by = $_POST['received_by'];
    $buttDetails = $_POST['buttDetails'];

    // Convert comma-separated string to JSON array if string
    if (is_string($buttDetails)) {
        $buttArray = array_map('trim', explode(',', $buttDetails));
    } elseif (is_array($buttDetails)) {
        $buttArray = $buttDetails;
    } else {
        $buttArray = [];
    }

    // Remove duplicate butt numbers
    $buttArray = array_unique($buttArray);

    // Build JSON payload for API
    $data = [
        "date" => $date,
        "buttrequestno" => $buttrequestno,
        "remark" => $remark,
        "weaponId" => $weaponId,
        "weaponName" => $weaponName,
        "received_by" => $received_by,
        "returnQTY" => (int)$returnQTY,
        "buttDetails" => $buttArray
    ];

    $json_data = json_encode($data);

    // cURL request
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'http://localhost:8080/api/butt-outward/create',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $json_data,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);

    if ($error) {
        $_SESSION['error_status'] = "cURL Error: " . $error;
        header("Location: ../butt_mainwarehouse_outward_report.php");
        exit();
    }

    $json_response = json_decode($response, true);

    if (!empty($json_response) && isset($json_response['code']) && $json_response['code'] == 200) {
        $_SESSION['success_status'] = "Butt Outward created successfully!";
        header("Location: ../butt_mainwarehouse_outward_report.php");
        exit();
    } else {
        $message = $json_response['message'] ?? "Failed to create Butt Outward!";
        $_SESSION['error_status'] = $message;
        header("Location: ../add_butt_outward.php");
        exit();
    }
}
