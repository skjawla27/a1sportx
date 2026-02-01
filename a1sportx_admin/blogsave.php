<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php'; // Include database connection
date_default_timezone_set('Asia/Kolkata'); // Set timezone to India
$current_datetime = date('Y-m-d H:i:s'); // Get current date and time

// Define the upload directory
$upload_dir = 'uploads/blog/';

// Ensure the upload directory exists and is writable
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0755, true)) {
        die("Failed to create upload directory: $upload_dir");
    }
}

if (!is_writable($upload_dir)) {
    die("Upload directory is not writable: $upload_dir");
}

// Function to redirect with a message
function redirectWithMessage($location, $message) {
    header("Location: $location?msg=" . urlencode($message));
    exit;
}

// Handle Delete Request
if (isset($_GET['DelId'])) {
    $DelId = filter_var($_GET['DelId'], FILTER_VALIDATE_INT);
    if ($DelId === false || $DelId <= 0) {
        redirectWithMessage('bloglist.php', 'Invalid Delete ID!');
    }

    try {
        // Fetch the image to delete it from the server
        $stmt = $pdo->prepare("SELECT image FROM blogs WHERE Id = ?");
        $stmt->execute([$DelId]);
        $old_image = $stmt->fetchColumn();

        // Delete the record (soft delete)
        $stmt = $pdo->prepare("UPDATE blogs SET IsDelete = 1 WHERE Id = ?");
        $stmt->execute([$DelId]);

        // Delete the image file if it exists
        if ($old_image && file_exists($upload_dir . $old_image)) {
            unlink($upload_dir . $old_image);
        }

        redirectWithMessage('bloglist.php', 'Record deleted successfully!');
    } catch (PDOException $e) {
        redirectWithMessage('bloglist.php', 'Error deleting record: ' . $e->getMessage());
    }
}

// Handle Form Submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $title = trim(filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING));
    $description = trim(filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING));
    $EditId = filter_input(INPUT_POST, 'EditId', FILTER_VALIDATE_INT);
    $EditFlag = filter_input(INPUT_POST, 'EditFlag', FILTER_VALIDATE_INT);
    $image = '';

    // Validate required fields
    if (empty($title)) {
        redirectWithMessage('bloglist.php', 'Title is required!');
    }
    if (empty($description)) {
        redirectWithMessage('bloglist.php', 'Description is required!');
    }

    // Validate EditId and EditFlag for edit mode
    if ($EditFlag == 1) {
        if ($EditId === false || $EditId <= 0) {
            redirectWithMessage('bloglist.php', 'Invalid Edit ID!');
        }
    }

    // Handle Image Upload
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $image_path = $upload_dir . $image_name;
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_type = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));

        // Allowed file types
        $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];

        // Validate file type
        if (!in_array($image_type, $allowed_types)) {
            redirectWithMessage('bloglist.php', 'Invalid file type! Only JPG, JPEG, PNG, and WEBP are allowed.');
        }

        // // Validate file size (e.g., max 5MB)
        // $max_file_size = 5 * 1024 * 1024; // 5MB in bytes
        // if ($_FILES['image']['size'] > $max_file_size) {
        //     redirectWithMessage('bloglist.php', 'File size exceeds the maximum limit of 5MB!');
        // }

        // Attempt to upload the file
        if (!move_uploaded_file($image_tmp, $image_path)) {
            redirectWithMessage('bloglist.php', 'Image upload failed! Check directory permissions or path.');
        }

        $image = $image_name;

        // If editing, delete the old image
        if ($EditFlag == 1 && !empty($image)) {
            $stmt = $pdo->prepare("SELECT image FROM blogs WHERE Id = ?");
            $stmt->execute([$EditId]);
            $old_image = $stmt->fetchColumn();
            if ($old_image && file_exists($upload_dir . $old_image)) {
                unlink($upload_dir . $old_image);
            }
        }
    } elseif ($EditFlag != 1) {
        // For new records, image is required
        redirectWithMessage('bloglist.php', 'Image is required for new records!');
    }

    try {
        if ($EditFlag == 1) {
            // Edit existing record
            if (!empty($image)) {
                // If a new image is uploaded, update the image field
                $stmt = $pdo->prepare("UPDATE blogs SET title = ?, description = ?, image = ?, UDate = ? WHERE Id = ?");
                $stmt->execute([$title, $description, $image, $current_datetime, $EditId]);
            } else {
                // If no new image, update only title and description
                $stmt = $pdo->prepare("UPDATE blogs SET title = ?, description = ?, UDate = ? WHERE Id = ?");
                $stmt->execute([$title, $description, $current_datetime, $EditId]);
            }
            $msg = "Record updated successfully!";
        } else {
            // Insert new record
            $stmt = $pdo->prepare("INSERT INTO blogs (title, description, image, CDate, UDate) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $image, $current_datetime, $current_datetime]);
            $msg = "Record submitted successfully!";
        }

        redirectWithMessage('bloglist.php', $msg);
    } catch (PDOException $e) {
        redirectWithMessage('bloglist.php', 'Database error: ' . $e->getMessage());
    }
}
?>