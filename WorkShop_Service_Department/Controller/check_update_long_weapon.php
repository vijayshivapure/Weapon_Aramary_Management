<?php

include "../config/config.php";

// Check if form is submitted
if (isset($_POST['update_material'])) {

    // Collect form data safely
    $id = $_POST['id'];
    $weaponName = $_POST['weapon_name'];
    $status = $_POST['status_name'];

    // You can add static or dynamic fields as needed
    $payload = [
        "id" => (int)$id,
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
    ];

    // Initialize cURL
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/long-weapon/update',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
    ));

    // Execute cURL and decode response
    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        $error_msg = curl_error($curl);
    }

    curl_close($curl);

    if (isset($error_msg)) {
        echo "<script>alert('cURL Error: $error_msg'); window.history.back();</script>";
        exit;
    }

    $responseData = json_decode($response, true);

    // Check response and show message
    if ($responseData && isset($responseData['status']) && $responseData['status'] === "success") {
        echo "<script>
                alert('Weapon record updated successfully!');
                window.location.href = '../view/long_weapon_report.php';
              </script>";
    } else {
        $msg = $responseData['message'] ?? 'Update failed. Please try again.';
        echo "<script>
                alert('Error: $msg');
                window.history.back();
              </script>";
    }
} else {
    echo "<script>
            alert('Invalid request!');
            window.history.back();
          </script>";
}
?>
