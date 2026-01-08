<?php

include "../config.php";

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_status'] = "Invalid request";
    header("Location: ../report_page.php");
    exit;
}

// Collect form inputs
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$date = $_POST['date'];
$weaponName = $_POST['weapon_name'];
$previousCount = $_POST['previous_count'];
$receivedCount = $_POST['received_count'];
$issuedCount = $_POST['issued_weapon_count'];
$balancedCount = $_POST['balanced_weapon_count'];
$remark = $_POST['remark'];

// ================================
// DECIDE ADD OR UPDATE
// ================================
if ($id > 0) {
    // 🔥 UPDATE API URL
    $apiURL = $base_url . "/api/workshop/weapon-daily/update";
} else {
    // 🔥 ADD API URL
    $apiURL = $base_url . "/api/workshop/weapon-daily/add";
}

// Prepare data to send
$postData = [
    "id" => $id,   // for add API it is ignored by backend
    "date" => $date,
    "weaponName" => $weaponName,
    "previousBalanceCount" => $previousCount,
    "receivedCount" => $receivedCount,
    "balancedWeaponCount" => $balancedCount,
    "issuedWeaponCount" => $issuedCount,
    "remark" => $remark
];

// ================================
// SEND DATA VIA cURL
// ================================
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => $apiURL,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => json_encode($postData),
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
]);

$response = curl_exec($curl);
curl_close($curl);

// Decode API response
$result = json_decode($response, true);

// ================================
// HANDLE API RESPONSE
// ================================
if ($result && isset($result['status']) && $result['status'] === "success") {
    
    if ($id > 0) {
        // SUCCESS UPDATE
        $_SESSION['success_status'] = "Weapon Daily Report updated successfully!";
        $encodedID = base64_encode($id);
        header("Location: ../daily_report.php?id={$encodedID}");
    } else {
        // SUCCESS ADD
        $_SESSION['success_status'] = "Weapon Daily Report added successfully!";
        if (isset($_POST['save_continue'])) {
            header("Location: ../daily_report.php");
        } else {
            header("Location: ../daily_report.php");
        }
    }

    exit;

} else {
    // ERROR
    $_SESSION['error_status'] = "Something went wrong. Please try again!";
    header("Location: ../daily_report.php");
    exit;
}
?>
