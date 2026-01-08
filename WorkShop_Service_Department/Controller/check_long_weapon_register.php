<?php

include '../config/config.php';

if (isset($_POST['submit'])) {

    $weaponName = trim($_POST['weaponName']);
   $status = $_POST['status_name'];

    // Prepare data for API
    $postData = json_encode(array(
        "weaponName" => $weaponName,
        "status" => $status,
        "action" => "Issued",
        "name" => "Ravi Kumar",
        "designation" => "Sergeant",
        "employeeNo" => "EMP102",
        "dateOfJoining" => "2021-06-15",
        "email" => "ravi.kumar@army.in",
        "phone" => "9876543210",
        "departmentName" => "Weapons Department",
        "departmentId" => "DPT102"
    ));

    // Initialize cURL
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/long-weapon/create', // ✅ Added http://
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    // ✅ Debug in case of failure
    // echo "<pre>$response</pre>"; exit;

    if ($err) {
        $_SESSION['error_status'] = "cURL Error: " . $err;
    } else {
        $json_response = json_decode($response, true);

        if (!empty($json_response['status']) && $json_response['status'] === 'success') {
            $_SESSION['success_status'] = "Weapon Name saved successfully.";
        } else {
            $_SESSION['error_status'] = "Weapon Name not saved.";
        }
    }

    header("Location: ../view/long_weapon_report.php");
    exit();
}
?>
