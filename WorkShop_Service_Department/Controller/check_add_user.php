<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ===============================
   CHECK FORM SUBMISSION
================================ */
if (isset($_POST['add_weapon'])) {

    /* ===============================
       COLLECT FORM DATA (SAFE)
    ================================ */
    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $password    = $_POST['password'] ?? '';
    $mobileno    = trim($_POST['mobileno'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $department  = trim($_POST['department'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $status      = trim($_POST['status'] ?? 'ACTIVE');
    $postingdate = trim($_POST['postingdate'] ?? '');
    $joiningdate = trim($_POST['joiningdate'] ?? '');

    /* ===============================
       BASIC FRONTEND VALIDATION
    ================================ */
    if (
        empty($name) || empty($email) || empty($password) ||
        empty($mobileno) || empty($designation) || empty($department)
    ) {
        $_SESSION['error_status'] = "All mandatory fields are required!";
        header("Location: ../add_user_report.php");
        exit;
    }

    /* ===============================
       PREPARE JSON PAYLOAD
    ================================ */
    $postData = json_encode([
        "name"        => $name,
        "email"       => $email,
        "password"    => $password,
        "mobileno"    => $mobileno,
        "designation" => $designation,
        "department"  => $department,
        "address"     => $address,
        "status"      => $status,
        "postingdate" => $postingdate,
        "joiningdate" => $joiningdate
    ]);

    /* ===============================
       cURL CALL TO SPRING BOOT
    ================================ */
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => 'http://localhost:8080/api/workshop-user/add',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json'
        ],
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($curl);
    $error    = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    /* ===============================
       HANDLE RESPONSE
    ================================ */
    if ($error) {
        $_SESSION['error_status'] = "API Connection Error: " . $error;
    } else {

        $result = json_decode($response, true);

        // ✅ SUCCESS
        if ($httpCode == 200 || $httpCode == 201) {
            $_SESSION['success_status'] = $result['message'] ?? "User added successfully!";
        }
        // ❌ VALIDATION / DUPLICATE ERRORS
        else {
            $_SESSION['error_status'] =
                $result['message'] ??
                "Failed to add user. Please check inputs.";
        }
    }

    header("Location: ../add_user_report.php");
    exit;
}

/* ===============================
   INVALID ACCESS
================================ */
$_SESSION['error_status'] = "Invalid request!";
header("Location: ../add_user_report.php");
exit;
