<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php'; // Include database connection
date_default_timezone_set('Asia/Kolkata'); // Set timezone to India
$current_datetime = date('Y-m-d H:i:s'); // Get current date and time

$upload_dir = 'uploads/'; // Directory to store uploaded images

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $EditId = $_POST['EditId'];
    $EditFlag = $_POST['EditFlag'];
    $image = '';

    // Handle Image Upload
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']); 
        $image_path = $upload_dir . $image_name;
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_type = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));

        // Allowed file types
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($image_type, $allowed_types)) {
            if (move_uploaded_file($image_tmp, $image_path)) {
                $image = $image_name; 
            } else {
                $msg = "Image upload failed!";
                header("Location: productlist.php?msg=$msg");
                exit;
            }
        } else {
            $msg = "Invalid file type! Only JPG, JPEG, PNG, and GIF allowed.";
            header("Location: productlist.php?msg=$msg");
            exit;
        }
    }

    if ($EditFlag == 1) {
        // Edit existing record
        if (!empty($image)) {
            $stmt = $pdo->prepare("UPDATE product SET title = ?, description = ?, image = ?, UDate = ? WHERE Id = ?");
            $stmt->execute([$title, $description, $image, $current_datetime, $EditId]);
        } else {
            $stmt = $pdo->prepare("UPDATE product SET title = ?, description = ?, UDate = ? WHERE Id = ?");
            $stmt->execute([$title, $description, $current_datetime, $EditId]);
        }
        $msg = "Record updated successfully!";
    } else {
        // Insert new record
        $stmt = $pdo->prepare("INSERT INTO product (title, description, image, CDate, UDate) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $image, $current_datetime, $current_datetime]);
        $msg = "Record submitted successfully!";
    }

    header("Location: productlist.php?msg=$msg");
    exit;
}

if (isset($_GET['DelId'])) {
    $DelId = $_GET['DelId'];
    $stmt = $pdo->prepare("UPDATE product SET IsDelete = 1 WHERE Id = ?");
    $stmt->execute([$DelId]);
    $msg = "Record deleted successfully!";
    header("Location: productlist.php?msg=$msg");
    exit;
}
?>
