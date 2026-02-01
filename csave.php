<?php 
require 'a1sportx_admin/db.php';



error_reporting(E_ALL);
ini_set('display_errors', 1);


date_default_timezone_set('Asia/Kolkata'); // Set timezone to India
$current_datetime = date('Y-m-d H:i:s'); // Get current date and time

// Function to redirect with a message
function redirectWithMessage($location, $message) {
    header("Location: $location?msg=" . urlencode($message));
    exit;
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING));
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $address = trim(filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING));
    $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING));


    // Insert data into the database
    try {
        $stmt = $pdo->prepare("INSERT INTO contact (name, email, address, message, CDate) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $address, $message, $current_datetime]);
        redirectWithMessage('contact.php', 'Message submitted successfully!');
    } catch (PDOException $e) {
        redirectWithMessage('contact.php', 'Error submitting message: ' . $e->getMessage());
    }
}
?>