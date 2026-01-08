<?php
include '../config.php';

// Check which button was clicked
if (isset($_POST['save_continue']) || isset($_POST['submit'])) {

    // Collect form data
    $date = $_POST['date'];
    $weaponName = $_POST['weapon_name'];
    $previousBalanceCount = $_POST['previous_count'];
    $receivedCount = $_POST['received_count'];
    $issuedWeaponCount = $_POST['issued_weapon_count'];
    $balancedWeaponCount = $_POST['balanced_weapon_count'];
    $remark = $_POST['remark'];

    // Prepare data array for API
    $postData = [
        "date" => $date,
        "weaponName" => $weaponName,
        "previousBalanceCount" => $previousBalanceCount,
        "receivedCount" => $receivedCount,
        "balancedWeaponCount" => $balancedWeaponCount,
        "issuedWeaponCount" => $issuedWeaponCount,
        "remark" => $remark
    ];

    // Initialize cURL
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $base_url . '/api/workshop/weapon-daily/create',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        $_SESSION['error_status'] = "cURL Error: " . $err;
    } else {
        $result = json_decode($response, true);
        if ($result && isset($result['status']) && $result['status'] === "success") {
            $_SESSION['success_status'] = $result['message'] ?? "Daily report added successfully!";
        } else {
            $_SESSION['error_status'] = $result['message'] ?? "Failed to add daily report.";
        }
    }

    // Redirect depending on button clicked
    if (isset($_POST['save_continue'])) {
        // Stay on the same form for "Save & Continue"
        header("Location: ../add_daily_report.php");
    } else {
        // Go to listing page for "Submit"
        header("Location: ../daily_report.php");
    }
    exit;

} else {
    $_SESSION['error_status'] = "Invalid form submission!";
    header("Location: ../daily_report.php");
    exit;
}
