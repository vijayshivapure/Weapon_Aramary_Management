<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    echo json_encode(['status' => 'error', 'message' => 'Username and password are required']);
    exit;
}

// Replace this with your actual DB user check, here is hardcoded example
$users = [
    'superadmin' => 'superpass',
    'admin' => 'adminpass',
    'clerk' => 'clerkpass',
    'inspection' => 'inspectpass',
];

if (isset($users[$username]) && $users[$username] === $password) {
    $_SESSION['username'] = $username;
    // Success
    echo json_encode(['status' => 'success']);
    exit;
}

// Invalid login
echo json_encode(['status' => 'error', 'message' => 'Invalid username or password']);
exit;
