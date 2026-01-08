<?php
include "../config.php";

// Check if form is submitted
if (isset($_POST['submit'])) {

    // Collect main form data
    $date = $_POST['date'];
    $weaponName = $_POST['weapon_name'];
    $remark = $_POST['description'];

    // Collect dynamic fields (arrays)
    $buttNos = $_POST['butt_no'] ?? [];
    $manufactureNos = $_POST['manufacture_no'] ?? [];
    $weaponConditions = $_POST['weapon_condition'] ?? [];

    // Prepare weaponConditionDetails as an array of objects
    $weaponConditionDetails = [];

    for ($i = 0; $i < count($buttNos); $i++) {
        $weaponConditionDetails[] = [
            "buttNo" => $buttNos[$i],
            "manufactureNo" => $manufactureNos[$i],
            "weaponCondition" => $weaponConditions[$i]
        ];
    }

    // Loop through each entry and send to API
    $allResponses = [];
    foreach ($weaponConditionDetails as $details) {
        $payload = [
            "date" => $date,
            "weaponName" => $weaponName,
            "remark" => $remark,
            "weaponConditionDetails" => $details
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $base_url . '/api/workshop/weapon-condition-registered/create',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $allResponses[] = json_decode($response, true);
    }

    // Check if API responded with success for all entries
    $successCount = 0;
    foreach ($allResponses as $res) {
        if (isset($res['status']) && $res['status'] === 'success') {
            $successCount++;
        }
    }

    if ($successCount === count($weaponConditionDetails)) {
        $_SESSION['success_status'] = "Weapon condition records created successfully!";
    } else {
        $_SESSION['error_status'] = "Failed to create some or all weapon condition records.";
    }

    // Redirect back to form page
    header("Location: ../weapon_condition_report.php");
    exit;
} else {
    // If form not submitted, redirect to form
    header("Location: ../weapon_condition_report.php");
    exit;
}
