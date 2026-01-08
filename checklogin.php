<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    header('Location: login.php?error=Please+fill+all+fields');
    exit;
}

// API PAYLOAD
$postData = json_encode([
    "username" => $username,
    "password" => $password
]);

// API CALL
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "http://localhost:8080/api/users/login",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $postData,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
]);
$response = curl_exec($curl);
curl_close($curl);

// Decode JSON response
$data = json_decode($response, true);

// Validate API response
if (!$data || $data['status'] !== 'success' || $data['code'] !== 200) {
    $msg = $data['message'] ?? 'Invalid login';
    header('Location: login.php?error=' . urlencode($msg));
    exit;
}

// Extract user
$user = $data['data'];   // IMPORTANT

$_SESSION['userId'] = $user['userId'];
$_SESSION['username'] = $user['username'];
$_SESSION['fullname'] = $user['fullname'];
$_SESSION['departmentId'] = $user['departmentId'];
$_SESSION['departmentName'] = $user['departmentName'];
$_SESSION['role'] = $user['role'];

// DEPARTMENT ROUTES
$departmentRoutes = [
    1 => "Admin_Department/admin_dashboard.php",
    // 2 => "Warehouse_Department/warehouse_dashboard.php",
    
    2 => "Godown_Stock_Department/warehouse_dashboard.php",   
    3 => "Magzine_Department/magzine_dashboard.php",
    // 4 => "Bell_Of_Arms_Department/bellofarms_dashboard.php",
    4 => "Bell_Of_Arms_Department/View/index.php",
    5 => "WorkShop_Service_Department/index.php",
    6 => "Butt_Department/butt_dashboard.php",
    7 => "Police_Station/policestation_dashboard.php"
];


// After successful login
$_SESSION['message'] = "Login successful! Welcome " . $user['fullname'];

// REDIRECT
if (isset($departmentRoutes[$user['departmentId']])) {
    header("Location: " . $departmentRoutes[$user['departmentId']]);
    exit;
} else {
    header("Location: login.php?error=Invalid+department+mapping");
    exit;
}
?>