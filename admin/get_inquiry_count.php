<?php
session_start();
require("config.php");

// Check if admin is logged in
if(!isset($_SESSION['auser'])) {
    // Return 0 if not logged in
    echo json_encode(['count' => 0]);
    exit;
}

// Get count of new inquiries
$sql = "SELECT COUNT(*) as count FROM property_inquiries WHERE status = 'new'";
$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);

// Return the count as JSON
header('Content-Type: application/json');
echo json_encode(['count' => $data ? $data['count'] : 0]);
?>
