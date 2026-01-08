<?php
include "../config.php";


// ✅ Check if form is submitted
if (isset($_POST['update_sparepart'])) {

    // Collect and sanitize form inputs
    $id = intval($_POST['id']);
    $sparePartName = trim($_POST['spare_part_name']);
    $weaponName = trim($_POST['weapon_name']);
    $weaponType = trim($_POST['weapon_type']);
    $status = trim($_POST['status_name']);

    // Prepare the data payload
    $payload = [
        "id" => $id,
        "sparePartName" => $sparePartName,
        "weaponName" => $weaponName,
        "weaponType" => $weaponType,
        "status" => $status,
        "action" => $active,

    ];

    // --- cURL API Request ---
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/workshop/sparepart/update', // ✅ Added http://
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    // Decode the API response
    $data = json_decode($response, true);

    // ✅ Check API Response
    if (isset($data['code']) && $data['code'] == 200) {
        $_SESSION['success_status'] = "Spare part updated successfully!";
    } else {
        $_SESSION['error_status'] = "Failed to update spare part!";
    }

    // Redirect back to update page (or list page)
    header("Location: ../add_sparepart_report.php");
    exit;
} else {
    $_SESSION['error_status'] = "Invalid request!";
    header("Location: ../add_sparepart_report.php");
    exit;
}
