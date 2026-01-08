<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* =========================
       FETCH FORM DATA
    ========================= */
    $id          = $_POST['id'] ?? '';
    $name        = $_POST['name'] ?? '';
    $email       = $_POST['email'] ?? '';
    $password    = $_POST['password'] ?? '';
    $mobileno    = $_POST['mobileno'] ?? '';
    $designation = $_POST['designation'] ?? '';

    $postingdate = $_POST['postingdate'] ?? '';
    $joiningdate = $_POST['joiningdate'] ?? '';
    $address     = $_POST['address'] ?? '';
    $department  = $_POST['department'] ?? '';
    $status      = $_POST['status'] ?? '';

    /* =========================
       PREPARE JSON PAYLOAD
    ========================= */
    $data = [
        "id"          => (int)$id,
        "name"        => $name,
        "email"       => $email,
        "password"    => $password,   // backend handles encryption
        "mobileno"    => $mobileno,
        "designation" => $designation,

        "postingdate" => $postingdate,
        "joiningdate" => $joiningdate,
        "address"     => $address,
        "department"  => $department,
        "status"      => $status,

        "updatedAt"   => date("Y-m-d\TH:i:s")
    ];

    $jsonData = json_encode($data);

    /* =========================
       cURL CALL
    ========================= */
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'http://localhost:8080/api/workshop-user/update',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $jsonData,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        $_SESSION['error_status'] = "Connection error: " . curl_error($curl);
        curl_close($curl);
        header("Location: ../add_user_report.php");
        exit;
    }

    curl_close($curl);

    /* =========================
       HANDLE RESPONSE
    ========================= */
    $result = json_decode($response, true);

    if ($result && isset($result['code']) && $result['code'] == 200) {
        $_SESSION['success_status'] = "User updated successfully!";
    } else {
        $_SESSION['error_status'] =
            $result['message'] ?? "Error updating user!";
    }

    header("Location: ../add_user_report.php");
    exit;
}

/* =========================
   INVALID REQUEST
========================= */
$_SESSION['error_status'] = "Invalid request method!";
header("Location: ../add_user_report.php");
exit;
