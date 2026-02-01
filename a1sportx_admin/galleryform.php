<?php 
session_start();
require "db.php";

if(!isset($_SESSION['Id'])) {
    header("Location: index.php");
    exit();
}

$EditId = "";
$EditFlag = "";
$title = "";
$description = "";
$image = "";

if (isset($_GET['EditId'])) {
    $EditId = $_GET['EditId'];
    $EditFlag = $_GET['EditFlag'];

    $stmt = $pdo->prepare("SELECT * FROM gallery WHERE Id = :EditId");
    $stmt->execute(['EditId' => $EditId]);
    $gal = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($gal) {
        $title = $gal['title'];
        $description = $gal['description'];
        $image = $gal['image']; // Assuming you have an image field
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A1 Sportx Admin Panel - Gallery Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        display: flex;
        min-height: 100vh;
        background: linear-gradient(135deg, #001f3f, #00d9ff);
        color: #fff;
    }

    /* Sidebar Styles */
    .sidebar {
        width: 250px;
        background: #001f3f;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 7px;
        box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
    }

    .sidebar h2 {
        text-align: center;
        font-size: 24px;
        font-weight: 600;
        color: #00d9ff;
    }

    .sidebar a {
        text-decoration: none;
        color: #fff;
        font-size: 18px;
        padding: 10px 15px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: background 0.3s ease, color 0.3s ease;
         border-bottom:2px solid white;
    }

    .sidebar a:hover {
        background: #00d9ff;
        color: #001f3f;
    }

    .sidebar i {
        font-size: 20px;
    }

    /* Main Content */
    .dashboard-container {
        flex: 1;
        padding: 20px;
    }

    .header {
        text-align: center;
        margin-bottom: 10px;
    }

    .header h1 {
        font-size: 36px;
        font-weight: 600;
    }

    /* Blog Form */
    .about-form {
        background: #ffffff;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        color: #001f3f;
        max-width: 600px;
        margin: 0 auto;
    }

    .about-form h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 28px;
        font-weight: 600;
        color: #001f3f;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #00d9ff;
        outline: none;
    }

    .form-group textarea {
        height: 150px;
        resize: none;
    }

    /* Image Upload */
    .form-group input[type="file"] {
        padding: 10px;
        background: #f1f1f1;
    }

    .form-group img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .submit-btn {
        width: 100%;
        background: #001f3f;
        color: #ffffff;
        padding: 12px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .submit-btn:hover {
        background: #00d9ff;
        color: #001f3f;
    }

    /* Media Queries for Responsive Design */
    @media (max-width: 1024px) {
        .sidebar {
            width: 200px;
        }

        .dashboard-container {
            padding: 15px;
        }

        .header h1 {
            font-size: 30px;
        }

        .about-form {
            padding: 30px;
            max-width: 500px;
        }

        .about-form h2 {
            font-size: 24px;
        }

        .form-group input,
        .form-group textarea {
            padding: 10px;
        }
    }

    @media (max-width: 768px) {
        body {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            padding: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar a {
            justify-content: center;
            font-size: 16px;
            padding: 12px;
             border-bottom:2px solid white;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .dashboard-container {
            padding: 15px;
        }

        .header h1 {
            font-size: 24px;
        }

        .about-form {
            padding: 20px;
            max-width: 100%; /* Full width on mobile */
            margin: 0 10px;
        }

        .about-form h2 {
            font-size: 20px;
        }

        .form-group input,
        .form-group textarea {
            padding: 10px;
            font-size: 13px;
        }

        .form-group input[type="file"] {
            padding: 8px;
        }

        .submit-btn {
            padding: 10px;
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .sidebar a {
            font-size: 14px;
            padding: 10px;
            border-bottom:2px solid white;
        }

        .sidebar i {
            font-size: 18px;
        }

        .header h1 {
            font-size: 20px;
        }

        .about-form {
            padding: 15px;
            margin: 0 5px;
        }

        .about-form h2 {
            font-size: 18px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            padding: 8px;
            font-size: 12px;
        }

        .form-group textarea {
            height: 120px;
        }

        .form-group input[type="file"] {
            padding: 6px;
        }

        .submit-btn {
            padding: 8px;
            font-size: 13px;
        }

        .form-group img {
            width: 80px;
        }
    }
</style>
</head>
<body>
    <div class="sidebar">
        <h2>A1 Sportx Admin</h2>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="aboutlist.php"><i class="fas fa-info-circle"></i> About Us</a>
        <a href="productlist.php"><i class="fas fa-box-open"></i> Products</a>
        <a href="gallerylist.php"><i class="fas fa-images"></i> Gallery</a>
        <a href="bloglist.php"><i class="fas fa-blog"></i> Blogs</a>
        <a href="contact.php"><i class="fas fa-envelope"></i> Contact Us</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="dashboard-container">
        <div class="header">
            <h1>Gallery Form</h1>
        </div>
        <div class="about-form">
            <h2>Gallery Section</h2>
            <form action="gallerysave.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="EditId" value="<?php echo htmlspecialchars($EditId); ?>">
                <input type="hidden" name="EditFlag" value="<?php echo htmlspecialchars($EditFlag); ?>">
                
                <!--<div class="form-group">-->
                <!--    <label for="title">Title</label>-->
                <!--    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" placeholder="Enter title">-->
                <!--</div>-->
                
                <!--<div class="form-group">-->
                <!--    <label for="description">Description</label>-->
                <!--    <textarea id="description" name="description" placeholder="Write description here..."><?php echo htmlspecialchars($description); ?></textarea>-->
                <!--</div>-->
                
                <div class="form-group">
                    <label for="image">Upload Image</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                
                <?php if (!empty($image)): ?>
                    <div class="form-group">
                        <p>Current Image:</p>
                        <img src="uploads/gallery/<?php echo htmlspecialchars($image); ?>" alt="Current Image" width="100">
                    </div>
                <?php endif; ?>
                
                <button type="submit" class="submit-btn">Save Changes</button>
            </form>
        </div>
    </div>
</body>
</html>
