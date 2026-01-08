<?php
include '../config/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data safely
    $id = $_POST['id'] ?? '';
    $weaponName = $_POST['weapon_name'] ?? '';
    $status = $_POST['status_name'] ?? '';

    if (empty($id) || empty($weaponName) || empty($status)) {
        die("<div style='color:red; padding:20px;'>Missing required fields</div>");
    }

    // Prepare payload for API (only updating relevant fields)
    $payload = [
        "id" => (int)$id,
        "weaponName" => $weaponName,
        "status" => $status,
        // Optional: send other fields as null (to prevent API error)
        "action" => null,
        "name" => null,
        "designation" => null,
        "employeeNo" => null,
        "dateOfJoining" => null,
        "email" => null,
        "phone" => null,
        "departmentName" => null,
        "departmentId" => null
    ];

    // Call API using cURL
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

    $response = curl_exec($curl);
    curl_close($curl);

    $json_response = json_decode($response, true);

    // Handle API response
    if ($json_response && $json_response['code'] == 200) {
        echo "<script>
            alert('Weapon updated successfully!');
            window.location.href = '../view/long_weapon_report.php';
        </script>";
    } else {
        $error = $json_response['message'] ?? 'Update failed.';
        echo "<script>
            alert('Error: $error');
            window.history.back();
        </script>";
    }
} else {
    echo "<div style='color:red; padding:20px;'>Invalid request method.</div>";
}
?>
