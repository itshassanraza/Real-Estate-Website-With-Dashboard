<?php
include("config.php");

// Set header to return JSON response
header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
    exit;
}

// Check if email is provided
if (!isset($_POST['email']) || empty($_POST['email'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Email is required'
    ]);
    exit;
}

$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
if (!$email) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Please enter a valid email address'
    ]);
    exit;
}

// Create table if not exists
$checkTableQuery = "SHOW TABLES LIKE 'newsletters'";
$tableExists = mysqli_query($con, $checkTableQuery);

if (!$tableExists || mysqli_num_rows($tableExists) == 0) {
    $createTableQuery = "CREATE TABLE `newsletters` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `email` varchar(255) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!mysqli_query($con, $createTableQuery)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Could not create subscribers table: ' . mysqli_error($con)
        ]);
        exit;
    }
}

// Check if email already exists
$checkQuery = "SELECT * FROM newsletters WHERE email = ?";
$stmt = mysqli_prepare($con, $checkQuery);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    echo json_encode([
        'status' => 'info',
        'message' => 'You are already subscribed to our newsletters'
    ]);
    exit;
}

// Insert new subscriber
$insertQuery = "INSERT INTO newsletters (email) VALUES (?)";
$stmt = mysqli_prepare($con, $insertQuery);
mysqli_stmt_bind_param($stmt, "s", $email);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Thank you for subscribing to our newsletters!'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Subscription failed. Please try again. Error: ' . mysqli_error($con)
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>
