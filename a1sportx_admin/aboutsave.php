<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php'; // Include database connection
date_default_timezone_set('Asia/Kolkata'); // Set timezone to India
$current_datetime = date('Y-m-d H:i:s'); // Get current date and time


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
	$EditId = $_POST['EditId'];
	$EditFlag = $_POST['EditFlag'];
    
    if ($EditFlag == 1) {
        // Edit existing record
       
        $stmt = $pdo->prepare("UPDATE abouts SET title = ?, description = ?, UDate = ? WHERE Id = ?");
        $stmt->execute([$title, $description, $current_datetime, $EditId]);
		$msg = "Record updated successfully!!!.";
    } else {
        // Insert new record
        $stmt = $pdo->prepare("INSERT INTO abouts (title, description, CDate, UDate) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $current_datetime, $current_datetime]);
		$msg = "Record submitted successfully!!!.";
    }
	
    header("Location: aboutlist.php?msg=$msg");
    exit;
}

if (isset($_GET['DelId'])) {
    $DelId = $_GET['DelId'];
    $stmt = $pdo->prepare("UPDATE abouts SET IsDelete = 1 WHERE Id = ?");
    $stmt->execute([$DelId]);
	$msg = "Record deleted successfully!!!.";
    header("Location: aboutlist.php?msg=$msg");
    exit;
}
?>