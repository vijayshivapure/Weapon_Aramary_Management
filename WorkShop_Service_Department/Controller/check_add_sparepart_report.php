<?php
include "../config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // === Get form data ===
    $weaponName  = $_POST['weaponName'] ?? '';
    $todaysCount = $_POST['todayCount'] ?? '';
    $summary     = $_POST['summary'] ?? '';
    $reportDate  = $_POST['reportDate'] ?? '';
    $remark      = $_POST['remark'] ?? '';
    $button      = $_POST['submit'] ?? ''; // Detect which button was clicked

    // === Basic validation ===
    if (empty($weaponName) || empty($todaysCount) || empty($summary) || empty($reportDate)) {
        $_SESSION['error_status'] = "All fields are required!";
        header("Location: ../view/add_shortweapon_daily_sparepartReport.php");
        exit;
    }

    // === Prepare JSON payload ===
    $payload = json_encode([
        "weaponName"  => $weaponName,
        "todaysCount" => (int)$todaysCount,
        "summary"     => $summary,
        "reportDate"  => $reportDate,
        "remark"      => $remark
    ]);

    // === Send data to API ===
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $base_url . '/api/workshop-daily-sparepart-shotweapon/add',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    // === Handle API Response ===
    if ($err) {
        $_SESSION['error_status'] = "cURL Error: " . $err;
    } else {
        $resData = json_decode($response, true);

        if (isset($resData['status']) && $resData['status'] === 'success') {
            $_SESSION['success_status'] = "Spare Part Shot Weapon Report added successfully!";
        } else {
            $_SESSION['error_status'] = "Failed to add report! " . ($resData['message'] ?? 'Unknown error.');
        }
    }

    // === Redirect based on button clicked ===
    if ($button === 'Save & Add New') {
        // Stay on same page to add new record
        header("Location: ../view/add_spareparts.php");
    } else {
        // Submit clicked — go to report list page
        header("Location: ../view/add_shortweapon_daily_sparepart.php"); // Replace with your report list page
    }
    exit;

} else {
    $_SESSION['error_status'] = "Invalid request method!";
    header("Location: ../view/add_shortweapon_daily_sparepart.php");
    exit;
}
?>
