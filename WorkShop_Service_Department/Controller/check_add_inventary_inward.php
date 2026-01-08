<?php
include '../config.php';

/*** FETCH COMMON FIELDS ***/
$date = $_POST['date'] ?? '';
$weapon_type = $_POST['weapon_type'] ?? '';

$reference_no = $_POST['reference_no'] ?? '';
$kit_commitee_no = $_POST['kit_commitee_no'] ?? '';
$total_quantity = $_POST['total_quantity'] ?? 0;
$received_quantity = $_POST['received_quantity'] ?? 0;
$balance_quantity = $total_quantity - $received_quantity;
$expiry_date = $_POST['expiry_date'] ?? '';
$received_by = $_POST['received_by'] ?? '';
$remark = $_POST['remark'] ?? '';

$manufacturerNames = $_POST['manufacturerNames'] ?? '';
$manufacturerNo = $_POST['manufacturer_no'] ?? '';

/*** BASE PAYLOAD ***/
$weapon_type = strtolower($_POST['weapon_type'] ?? '');

$payload = [
    "weaponType" => $weapon_type,
    "date" => $date,
    "referenceNo" => $reference_no,
    "kitCommiteeNo" => $kit_commitee_no,
    "totalQuantity" => (int)$total_quantity,
    "receivedQuantity" => (int)$received_quantity,
    "expiryDate" => $expiry_date,
    "receivedBy" => $received_by,
    "remark" => $remark,
    "manufacturerNames" => $manufacturerNames,
    "manufacturerNos" => $manufacturerNo
];

if ($weapon_type === "weapon") {

    if (empty($_POST['weapon_id'])) {
        $_SESSION['error_status'] = "Weapon ID missing. Please select a weapon.";
        header("Location: ../inventary_inward_mainwarehouse_report.php");
        exit;
    }

    $payload["weaponId"] = $_POST['weapon_id'];
    $payload["weaponName"] = $_POST['weaponName'];
    $payload["buttNo"] = $_POST['butt_no'] ?? [];
}

if ($weapon_type === "sparepart") {
    $payload["sparePartId"] = $_POST['sparePartId'];
    $payload["sparePartName"] = $_POST['sparePartName'];
}





/****************************************************************
 *                      SEND CURL REQUEST
 ****************************************************************/
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'http://localhost:8080/api/warehouse/inventory/inward/add',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
]);

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);

/****************************************************************
 *                      HANDLE RESPONSE
 ****************************************************************/
if ($result && isset($result['status']) && $result['status'] === 'success') {
    $_SESSION['success_status'] = $result['message'] ?? 'Inward record saved successfully.';
    header("Location: ../inventary_inward_mainwarehouse_report.php");
    exit;
} else {
    $_SESSION['error_status'] = $result['message'] ?? 'Error saving inward record.';
    header("Location: ../inventary_inward_mainwarehouse_report.php");
    exit;
}
