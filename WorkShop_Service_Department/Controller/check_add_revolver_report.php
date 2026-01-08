<?php
include '../config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $postData = json_encode([
        "date" => $_POST['date'],
        "revolverRepairName" => $_POST['revolver_name'],
        "buttNo" => $_POST['butt_no'],
        "manufacturerNo" => $_POST['manufacturer_no'],
        "departmentLocation" => $_POST['department_location'],
        "preservationReport" => $_POST['preservation_report'],
        "quarterlyReport" => $_POST['quarterly_report'],
        "annualReport" => $_POST['annual_report'],
        "remark" => $_POST['remark']
    ]);

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $base_url . "/api/workshop/revolverReport/create",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"]
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    $result = json_decode($response, true);

    if($result['status'] == 'success') {
        $_SESSION['success_status'] = "Revolver report added successfully!";
    } else {
        $_SESSION['error_status'] = "Failed to add revolver report!";
    }

    header("Location: ../revolver_add_list.php");
    exit();
}
