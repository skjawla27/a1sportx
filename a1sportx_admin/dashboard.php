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
    <title>A1 Sportx Admin Panel - Dashboard</title>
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
        border-bottom: 2px solid white;
    }

    .sidebar a:hover {
        background: #00d9ff;
        color: #001f3f;
    }

    .sidebar i {
        font-size: 20px;
    }

    /* Dashboard Content */
    .dashboard-container {
        flex: 1;
        padding: 40px;
    }

    .header {
        text-align: center;
        margin-bottom: 30px;
    }

    .header h1 {
        font-size: 36px;
        font-weight: 600;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .card {
        background: #ffffff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        text-align: center;
        color: #001f3f;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .card i {
        font-size: 40px;
        margin-bottom: 15px;
        color: #00d9ff;
    }

    .card h3 {
        font-size: 22px;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .card p {
        font-size: 14px;
    }

    /* Media Queries for Tablet and Mobile */
    @media (max-width: 1024px) {
        .sidebar {
            width: 200px;
        }

        .dashboard-container {
            padding: 30px;
        }

        .header h1 {
            font-size: 30px;
        }

        .cards {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }

        .card {
            padding: 20px;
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
            padding: 20px;
        }

        .header h1 {
            font-size: 24px;
        }

        .cards {
            grid-template-columns: 1fr; /* Single column for mobile */
            gap: 15px;
        }

        .card {
            padding: 20px;
        }

        .card h3 {
            font-size: 18px;
        }

        .card i {
            font-size: 32px;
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

        .dashboard-container {
            padding: 15px;
        }

        .header h1 {
            font-size: 20px;
        }

        .card {
            padding: 15px;
        }

        .card h3 {
            font-size: 16px;
        }

        .card p {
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

    <!-- Main Dashboard Content -->
    <div class="dashboard-container">
        <div class="header">
            <h1>A1 Sportx Admin Dashboard</h1>
        </div>
        <div class="cards">
            <div class="card">
                <i class="fas fa-users"></i>
                <h3>Manage Teams</h3>
                <p>Add, edit, and manage your sports teams efficiently.</p>
            </div>
            <div class="card">
                <i class="fas fa-calendar-alt"></i>
                <h3>Schedule Matches</h3>
                <p>Organize match fixtures and track game schedules.</p>
            </div>
            <div class="card">
                <i class="fas fa-chart-line"></i>
                <h3>Performance Stats</h3>
                <p>Analyze player and team performance data.</p>
            </div>
            <div class="card">
                <i class="fas fa-cog"></i>
                <h3>Settings</h3>
                <p>Customize and manage panel settings easily.</p>
            </div>
        </div>
    </div>
</body>
</html>
