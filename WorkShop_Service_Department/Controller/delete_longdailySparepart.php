<?php

include "../config/config.php"; // contains $base_url

if (!isset($_GET['id'])) {
    $_SESSION['error_status'] = "Invalid delete request!";
    header("Location: ../view/report_long_weapon.php");
    exit();
}

$id = intval($_GET['id']);

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop/spare-part-shot-weapon-report/delete',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(["id" => $id]),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);

if ($data && isset($data['status']) && $data['status'] === 'success') {
    $_SESSION['success_status'] = "Record deleted successfully!";
} else {
    $_SESSION['error_status'] = "Failed to delete record. Please try again!";
}

// Return to same page
header("Location: ../add_longweapon_daily_sparepartReport.php");
exit();
?>
