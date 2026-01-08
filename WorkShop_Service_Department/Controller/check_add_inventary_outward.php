<?php
include '../config.php';


/*** FETCH FORM DATA ***/
$date = $_POST['date'] ?? '';
$weapon_type = strtolower($_POST['weapon_type'] ?? ''); // lowercase for consistency

$reference_no = $_POST['reference_no'] ?? '';
$kit_commitee_no = $_POST['kit_commitee_no'] ?? '';
$total_quantity = (int)($_POST['total_quantity'] ?? 0);
$returned_quantity = (int)($_POST['returned_quantity'] ?? 0); // outward quantity
$balance_quantity = $total_quantity - $returned_quantity;

$expiryDate = $_POST['expiryDate'] ?? '';
$receivedBy = $_POST['receivedBy'] ?? '';
$remark = $_POST['remark'] ?? '';

$manufacturerName = $_POST['manufacturer_name'] ?? '';
$manufacturerNo = $_POST['manufacturer_no'] ?? '';

$weaponId = $_POST['weapon_id'] ?? '';
$weaponName = $_POST['weapon_name'] ?? '';
$sparePartId = $_POST['sparePartId'] ?? '';
$sparePartName = $_POST['sparePartName'] ?? '';
$buttNo = $_POST['butt_no'] ?? []; // array of butt numbers

/**** VALIDATION ****/
if (!in_array($weapon_type, ['weapon', 'sparepart'])) {
    $_SESSION['error_status'] = "⚠️ Invalid weapon type selected.";
    header("Location: ../add_inventary_outward.php");
    exit;
}

// Weapon-specific validation
if ($weapon_type === 'weapon') {
    if (empty($weaponId) || empty($weaponName)) {
        $_SESSION['error_status'] = "Weapon ID and Weapon Name are required.";
        header("Location: ../add_inventary_outward.php");
        exit;
    }

    if ($returned_quantity <= 0 && empty($buttNo)) {
        $_SESSION['error_status'] = "Outward quantity must be greater than zero or select at least one Butt No.";
        header("Location: ../add_inventary_outward.php");
        exit;
    }
}

// SparePart-specific validation
if ($weapon_type === 'sparepart') {
    if (empty($sparePartId) || empty($sparePartName)) {
        $_SESSION['error_status'] = "Spare Part ID and Name are required.";
        header("Location: ../add_inventary_outward.php");
        exit;
    }
}


/*** BUILD PAYLOAD ***/
$payload = [
    "weaponType" => $weapon_type, // weapon or sparepart
    "date" => $date,
    "weaponId" => $weaponId,
    "weaponName" => $weaponName,
    "sparePartId" => $sparePartId,
    "sparePartName" => $sparePartName,
    "buttNo" => $buttNo, // array of butt numbers, can be empty for sparepart
    "manufacturerName" => $manufacturerName,
    "manufacturerNo" => $manufacturerNo,
    "referenceNo" => $reference_no,
    "kitCommiteeNo" => $kit_commitee_no,
    "totalQuantity" => $total_quantity,
    "returnedQuantity" => $returned_quantity,
    "balanceQuantity" => $balance_quantity,
    "expiryDate" => $expiryDate,
    "receivedBy" => $receivedBy,
    "remark" => $remark
];

/*** CURL REQUEST TO API ***/
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => $base_url . '/api/workshop/inventory/outward/add',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
]);

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);

/*** HANDLE API RESPONSE ***/
if ($result && isset($result['status']) && $result['status'] === 'success') {
    $_SESSION['success_status'] = $result['message'] ?? 'Outward saved successfully.';
    header("Location: ../inventary_outward_mainwarehouse_report.php");
    exit;
} else {
    $_SESSION['error_status'] = $result['message'] ?? 'Error saving outward. Please check stock or form data.';
    header("Location: ../inventary_outward_mainwarehouse_report.php");
    exit;
}
