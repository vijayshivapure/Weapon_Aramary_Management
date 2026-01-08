<?php
session_start();
include "../config.php"; // contains $base_url

if (!isset($_GET['id'])) {
    $_SESSION['error_status'] = "Invalid request! ID missing.";
    header("Location: ../view/add_shortweapon_daily_sparepart.php");
    exit;
}

$id = intval($_GET['id']);

// API DELETE Call
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . '/api/workshop-daily-sparepart-shotweapon/delete',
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

// Check API response
if (isset($data['status']) && $data['status'] === 'success') {
    $_SESSION['success_status'] = "Record deleted successfully!";
} else {
    $_SESSION['error_status'] = "Failed to delete record!";
}

// Redirect back to listing page
header("Location: ../view/add_shortweapon_daily_sparepart.php");
exit;
?>
