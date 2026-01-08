<?php
include '../config/config.php';
if (isset($_POST['submit'])) {
    $weaponName = $_POST['weaponName'];
    $status = $_POST['status_name'];

    // Static demo data for now
    $postData = [
        "srNo" => "1",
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

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $base_url . '/api/shot-weapon/create',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    $data = json_decode($response, true);

    if (isset($data['status']) && $data['status'] === 'success') {
        $_SESSION['success_status'] = "Weapon added successfully!";
        header("Location: ../view/add_short_weapon_report.php");
        exit;
    } else {
        $message = $data['message'] ?? 'Something went wrong';
        $_SESSION['error_status'] = $message;
        header("Location: ../view/add_short_weapon_report.php?id_no=" . base64_encode($id));
        exit;
    }

}
?>
