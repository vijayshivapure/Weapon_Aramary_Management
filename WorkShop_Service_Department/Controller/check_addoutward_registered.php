<?php
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================================================
   FETCH FORM DATA
===================================================== */
$date        = $_POST['date'] ?? '';
$weapon_type = trim($_POST['weapon_type'] ?? '');

$location    = $_POST['location'] ?? '';
$remark      = $_POST['remark'] ?? '';
$inward_no   = $_POST['inward_no'] ?? '';
$outword_no  = $_POST['outword_no'] ?? '';
$ditributedBy  = $_POST['ditributedBy'] ?? '';

$total_quantity = $_POST['totalQuantity'] ?? '';

$weaponId      = trim($_POST['weapon_id'] ?? '');
$weaponName    = trim($_POST['weapon_name_hidden'] ?? '');

$sparePartId   = trim($_POST['sparePartId'] ?? '');
$sparePartName = trim($_POST['sparePartName'] ?? '');

/* 🔥 REQUIRED ARRAYS (POSTMAN MATCH) */
$buttNo         = $_POST['butt_no'] ?? [];
$buttNo     = $_POST['butt_no'] ?? [];
$totalCount = count($buttNo);

/* AUTO-GENERATE manufacturer numbers */
$manufacturerNo = [];
foreach ($buttNo as $index => $butt) {
    $manufacturerNo[] = 'MAN_' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
}


/* =====================================================
   VALIDATION
===================================================== */
if (!in_array($weapon_type, ['Weapon', 'SparePart'], true)) {
    $_SESSION['error_status'] = "Invalid weapon type selected.";
    header("Location: ../outward_registered.php");
    exit;
}

if ($total_quantity === '' || (int)$total_quantity <= 0) {
    $_SESSION['error_status'] = "Quantity must be greater than zero.";
    header("Location: ../outward_registered.php");
    exit;
}

if ($weapon_type === 'Weapon') {
    if ($weaponId === '' || $weaponName === '') {
        $_SESSION['error_status'] = "Weapon ID and Name required.";
        header("Location: ../outward_registered.php");
        exit;
    }

    if (empty($buttNo)) {
        $_SESSION['error_status'] = "At least one Butt No is required.";
        header("Location: ../outward_registered.php");
        exit;
    }
}

/* =====================================================
   BUILD PAYLOAD (EXACT POSTMAN STRUCTURE)
===================================================== */
$payload = [
    "weaponType"    => $weapon_type,
    "date"          => $date,
    "location"      => $location,
    "remark"        => $remark,
    "inward_no"     => $inward_no,
    "outwordNo"     => $outword_no,
    "ditributedBy"     => $ditributedBy,
    "totalQuantity" => (string)$total_quantity
];

if ($weapon_type === 'Weapon') {
    $payload["weaponId"]        = $weaponId;
    $payload["weaponName"]      = $weaponName;
    $payload["buttNo"]          = array_values($buttNo);
    $payload["manufacturerNo"]  = array_values($manufacturerNo);
    $payload["totalCount"]      = (string)$totalCount;
}

if ($weapon_type === 'SparePart') {
    $payload["sparePartId"]     = $sparePartId;
    $payload["sparePartName"]   = $sparePartName;
}

/* =====================================================
   SEND TO SPRING BOOT BACKEND
===================================================== */
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL            => 'http://localhost:8080/api/outward-registered/create',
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
   HANDLE RESPONSE
===================================================== */
if ($curl_error) {
    $_SESSION['error_status'] = "cURL Error: " . $curl_error;
} elseif ($http_code !== 200) {
    $_SESSION['error_status'] = "Backend Error ($http_code)";
} elseif (isset($result['status']) && $result['status'] === 'success') {
    $_SESSION['success_status'] = $result['message'];
} else {
    $_SESSION['error_status'] = "Error saving outward record.";
}

header("Location: ../outward_registered.php");
exit;
