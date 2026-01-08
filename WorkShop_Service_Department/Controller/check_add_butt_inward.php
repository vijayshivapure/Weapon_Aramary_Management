<?php
include "../config.php";

// ---- VALIDATE REQUIRED FIELDS ----
if (
    !isset($_POST['weaponId']) ||
    !isset($_POST['weaponName']) ||
    !isset($_POST['date']) ||
    !isset($_POST['receivedButtQTY'])
) {
    echo "<pre>ERROR: Required fields missing!</pre>";
    exit;
}

// ---- PREPARE PAYLOAD ----
$data = [
    "date" => $_POST['date'],
    "weaponId" => $_POST['weaponId'],
    "weaponName" => $_POST['weaponName'],
    "receivedButtQTY" => intval($_POST['receivedButtQTY']),
    "buttrequestno" => $_POST['buttrequestno'] ?? "",
    "receivedBy" => $_POST['receivedBy'] ?? "",
    "remark" => $_POST['remark'] ?? "",
    "expiryDate" => $_POST['expiryDate'] ?? ""

];

$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $base_url . "/api/butt-inward/create",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode($data)
));

$response = curl_exec($curl);
$curl_error = curl_error($curl);
curl_close($curl);

// ---- SHOW CURL ERROR ----
if ($curl_error) {
    echo "<pre>CURL ERROR:\n$curl_error</pre>";
    exit;
}

// ---- PARSE BACKEND ----
$result = json_decode($response, true);

// If backend JSON invalid
if ($result === null) {
    echo "<pre>RAW BACKEND RESPONSE (NOT JSON):\n$response</pre>";
    exit;
}

// Backend explicit error
if (isset($result['status']) && $result['status'] === 'error') {
    echo "<pre>BACKEND ERROR:\n" . $result['message'] . "</pre>";
    exit;
}

// Success
if (isset($result['status']) && $result['status'] === 'success') {
    $_SESSION['success_status'] = "Butt Inward Added Successfully!";
    header("Location: ../butt_mainwarehouse_inward_report.php");
    exit;
}

// Unknown response
echo "<pre>UNKNOWN BACKEND RESPONSE:\n$response</pre>";
exit;
