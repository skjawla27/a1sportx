<?php 
session_start();

if(!isset($_SESSION['Id'])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A1 SportX Admin Panel - Contact</title>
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

    /* Blog List */
    .blog-list {
        background: #ffffff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        color: #001f3f;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background: #001f3f;
        color: #fff;
    }

    tr:hover {
        background: #f1f1f1;
    }

    .action-btns {
        display: flex;
        gap: 10px;
    }

    .edit-btn, .delete-btn {
        padding: 8px 12px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .edit-btn {
        background: #00d9ff;
        color: #001f3f;
    }

    .edit-btn:hover {
        background: #008cba;
    }

    .delete-btn {
        background: #ff4c4c;
        color: #fff;
    }

    .delete-btn:hover {
        background: #d63434;
    }

    /* Image Styling */
    .blog-img {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        object-fit: cover;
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

        .blog-list {
            padding: 20px;
        }

        th, td {
            padding: 12px;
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
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .dashboard-container {
            padding: 15px;
        }

        .header {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }

        .header h1 {
            font-size: 24px;
        }

        .blog-list {
            padding: 15px;
        }

        table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }

        th, td {
            padding: 10px;
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .sidebar a {
            font-size: 14px;
            padding: 10px;
        }

        .sidebar i {
            font-size: 18px;
        }

        .header h1 {
            font-size: 20px;
        }

        .blog-list {
            padding: 10px;
        }

        th, td {
            padding: 8px;
            font-size: 12px;
        }
    }
</style><style>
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
        border-bottom: 2px solid white;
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

    /* Blog List */
    .blog-list {
        background: #ffffff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        color: #001f3f;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background: #001f3f;
        color: #fff;
    }

    tr:hover {
        background: #f1f1f1;
    }

    .action-btns {
        display: flex;
        gap: 10px;
    }

    .edit-btn, .delete-btn {
        padding: 8px 12px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .edit-btn {
        background: #00d9ff;
        color: #001f3f;
    }

    .edit-btn:hover {
        background: #008cba;
    }

    .delete-btn {
        background: #ff4c4c;
        color: #fff;
    }

    .delete-btn:hover {
        background: #d63434;
    }

    /* Image Styling */
    .blog-img {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        object-fit: cover;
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

        .blog-list {
            padding: 20px;
        }

        th, td {
            padding: 12px;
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
            border-bottom: 2px solid white;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .dashboard-container {
            padding: 15px;
        }

        .header {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }

        .header h1 {
            font-size: 24px;
        }

        .blog-list {
            padding: 15px;
        }

        table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }

        th, td {
            padding: 10px;
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .sidebar a {
            font-size: 14px;
            padding: 10px;
            border-bottom: 2px solid white;
        }

        .sidebar i {
            font-size: 18px;
        }

        .header h1 {
            font-size: 20px;
        }

        .blog-list {
            padding: 10px;
        }

        th, td {
            padding: 8px;
            font-size: 12px;
        }
    }
</style>
</head>
<body>
    <!-- Sidebar -->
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

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <div class="header" style="display: flex; justify-content: space-between; align-items: center;">
            <h1>Contact</h1>
            
        </div>
        <div class="blog-list">
            <table>
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
						<th>Message</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php 
                          $sel = "SELECT * FROM contact ORDER BY Id DESC";
                          $res = $pdo->prepare($sel);
                          $res->execute();
                          $rows = $res->FetchAll();
                          $SNo = 1;
                          foreach ($rows as $row){
                          ?>
                    <tr>
                        <td><?php echo $SNo++;?></td>
                        <td><?php echo $row['name'];?></td>
                        <td><?php echo $row['email'];?></td>
                        <td><?php echo $row['address'];?></td>
						<td><?php echo $row['message'];?>.</td>
                        
                    </tr>
                    <?php
                          }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
