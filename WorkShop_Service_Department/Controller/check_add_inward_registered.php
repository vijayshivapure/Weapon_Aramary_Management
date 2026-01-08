<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================================================
   FETCH FORM DATA
===================================================== */

// 🔥 distributionId (decoded from hidden id_no)
$distributionId = (int)($_POST['distribution_id'] ?? 0);

// 🔥 VALIDATE distributionId (ADDED)
if (!$distributionId || (int)$distributionId <= 0) {
    $_SESSION['error_status'] = "Invalid Distribution ID.";
    header("Location: ../inward_registered.php");
    exit;
}

$date        = $_POST['date'] ?? '';
$weapon_type = trim($_POST['weapon_type_hidden'] ?? '');

$location    = $_POST['location'] ?? '';
$receivedBy   = $_POST['receivedBy '] ?? '';

$remark      = $_POST['remark'] ?? '';
$inward_no   = $_POST['inward_no'] ?? ('INV' . rand(100000, 999999));
$outword_no  = $_POST['outward_no'] ?? ('OUT' . rand(100000, 999999));

$total_quantity = $_POST['totalQuantity'] ?? '';

$weaponId   = trim($_POST['weapon_id'] ?? '');
$weaponName = trim($_POST['weapon_name_hidden'] ?? '');

$sparePartId   = trim($_POST['sparePartId'] ?? '');
$sparePartName = trim($_POST['sparePartName'] ?? '');

/* REQUIRED ARRAYS */
$buttNo = $_POST['butt_no'] ?? [];
$buttNo = is_array($buttNo) ? array_values($buttNo) : [$buttNo];
$totalCount = count($buttNo);

/* AUTO-GENERATE MANUFACTURER NUMBERS */
$manufacturerNo = [];
foreach ($buttNo as $index => $butt) {
    $manufacturerNo[] = 'MAN_' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
}

/* =====================================================
   VALIDATION (SAME AS OUTWARD)
===================================================== */
if (!in_array($weapon_type, ['Weapon', 'SparePart'], true)) {
    $_SESSION['error_status'] = "Invalid weapon type selected.";
    header("Location: ../inward_registered.php");
    exit;
}

if ($total_quantity === '' || (int)$total_quantity <= 0) {
    $_SESSION['error_status'] = "Quantity must be greater than zero.";
    header("Location: ../inward_registered.php");
    exit;
}

if ($weapon_type === 'Weapon') {
    if ($weaponId === '' || $weaponName === '') {
        $_SESSION['error_status'] = "Weapon ID and Name required.";
        header("Location: ../inward_registered.php");
        exit;
    }

    if (empty($buttNo)) {
        $_SESSION['error_status'] = "At least one Butt No is required.";
        header("Location: ../inward_registered.php");
        exit;
    }
}

/* =====================================================
   BUILD PAYLOAD (EXACT BACKEND FORMAT)
===================================================== */
$payload = [
    "distributionId" => (int)$distributionId,   // 🔥 ADDED (ONLY REQUIRED CHANGE)
    "weaponType"     => $weapon_type,
    "date"           => $date,
    "location"       => $location,
    "remark"         => $remark,
    "inward_no"      => $inward_no,
    "receivedBy"      => $receivedBy,
    "outwordNo"      => $outword_no,
    "totalQuantity"  => (string)$total_quantity
];

if ($weapon_type === 'Weapon') {
    $payload["weaponId"]       = $weaponId;
    $payload["weaponName"]     = $weaponName;
    $payload["buttNo"]         = $buttNo;
    $payload["manufacturerNo"] = $manufacturerNo;
    $payload["totalCount"]     = (string)$totalCount;
}

if ($weapon_type === 'SparePart') {
    $payload["sparePartId"]   = $sparePartId;
    $payload["sparePartName"] = $sparePartName;
}

/* =====================================================
   SEND TO SPRING BOOT BACKEND
===================================================== */
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL            => 'http://localhost:8080/api/workshop/inward-registered/add',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
]);

$response   = curl_exec($curl);
$curl_error = curl_error($curl);
$http_code  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

$result = json_decode($response, true);

/* =====================================================
   HANDLE RESPONSE (ROBUST)
===================================================== */
if ($curl_error) {
    $_SESSION['error_status'] = "cURL Error: " . $curl_error;
} elseif ($http_code !== 200) {
    $_SESSION['error_status'] = "Backend Error ($http_code)";
} elseif (isset($result['status']) && $result['status'] === 'success') {
    $_SESSION['success_status'] = $result['message'];
} else {
    $_SESSION['error_status'] = $result['message'] ?? "Error saving inward record.";
}

header("Location: ../inward_registered.php");
exit;
