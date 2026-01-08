<?php
include '../config/config.php';

// ==== Validate Form Data ====
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $weaponName = trim($_POST['weaponName'] ?? '');
    $todaysCount = trim($_POST['todayCount'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $reportDate = trim($_POST['reportDate'] ?? '');
    $remark = trim($_POST['remark'] ?? '');

    if ($id <= 0 || $weaponName === '' || $todaysCount === '' || $summary === '' || $reportDate === '') {
        $_SESSION['error_status'] = "Please fill all required fields!";
        header("Location: ../view/add_longweapon_daily_sparepartReport.php?id=" . $id);
        exit;
    }

    // ==== Prepare API Request Data ====
    $postData = [
        "id" => $id,
        "weaponName" => $weaponName,
        "todaysCount" => (int)$todaysCount,
        "summary" => $summary,
        "reportDate" => $reportDate,
        "remark" => $remark
    ];

    // ==== Call the Update API ====
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/workshop/dailySparePartLongWeapon/update',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    $data = json_decode($response, true);

    // ==== Handle API Response ====
    if (isset($data['status']) && $data['status'] === 'success') {
        $_SESSION['success_status'] = $data['message'] ?? 'Record updated successfully!';
    } else {
        $_SESSION['error_status'] = $data['message'] ?? 'Failed to update record.';
    }

    // ==== Redirect Back to Edit Page ====
    header("Location: ../view/add_longweapon_daily_sparepartReport.php?id=" . $id);
    exit;
} else {
    $_SESSION['error_status'] = "Invalid request!";
    header("Location: ../view/add_longweapon_daily_sparepartReport.php");
    exit;
}
?>
