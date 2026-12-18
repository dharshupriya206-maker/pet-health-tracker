<?php
session_start();
include("db.php");

// Admin Login Check
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';

// Dynamic Counts for Admin Dashboard
$totalUsers = 0;
$totalDoctors = 0;
$totalVaccinations = 0;
$totalPets = 0;

$uQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
if ($uQuery && $row = mysqli_fetch_assoc($uQuery)) $totalUsers = $row['total'];

$dQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM doctors");
if ($dQuery && $row = mysqli_fetch_assoc($dQuery)) $totalDoctors = $row['total'];

$vQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM vaccinations");
if ($vQuery && $row = mysqli_fetch_assoc($vQuery)) $totalVaccinations = $row['total'];

// Total Registered Pets Count for Card
$pQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pets");
if ($pQuery && $row = mysqli_fetch_assoc($pQuery)) $totalPets = $row['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pet Health Tracker</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #fdf2f8; /* Soft Pink Background */
        }

        /* Sidebar Styles - Pink/Dark Rose Theme */
        .sidebar {
            width: 260px;
            background: #831843; /* Dark Rose */
            color: white;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }

        .sidebar .brand {
            padding: 10px 25px 30px;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 1px solid #9d174d;
        }

        .sidebar .menu {
            list-style: none;
            margin-top: 20px;
        }

        .sidebar .menu li a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 25px;
            color: #fbcfe8;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        .sidebar .menu li a:hover,
        .sidebar .menu li a.active {
            background: #9d174d;
            color: #ffffff;
            border-left: 4px solid #f472b6;
        }

        .sidebar-footer {
            padding: 20px 25px;
            border-top: 1px solid #9d174d;
        }

        .user-info {
            font-size: 14px;
            color: #fbcfe8;
            margin-bottom: 15px;
        }

        /* Main Content Layout */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(131, 24, 67, 0.05);
            border-left: 5px solid #ec4899;
        }

        .top-header h1 {
            font-size: 24px;
            color: #831843;
        }

        /* Banner */
        .banner {
            background: linear-gradient(135deg, #831843, #be185d);
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .banner h2 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .banner p {
            color: #fbcfe8;
            font-size: 14px;
        }

        /* Stats Grid (4 Cards) */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
            
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(131, 24, 67, 0.05);
            border-top: 4px solid #ec4899;
            
            
        }

        .stat-card h4 {
            color: #9d174d;
            font-size: 13px;
            text-transform: uppercase;
            margin-bottom: 8px;
            
        }

        .stat-card h2 {
            font-size: 28px;
            color: #831843;
        }

        /* Action Grid */
        .section-title {
            font-size: 18px;
            color: #831843;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .action-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(131, 24, 67, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid #fbcfe8;
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #831843;
            margin-bottom: 10px;
        }

        .action-card p {
            color: #701a75;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .btn-link {
            background: #db2777;
            color: white;
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-link:hover {
            background: #be185d;
        }

        .btn-logout {
            background: #ef4444;
        }

        .btn-logout:hover {
            background: #dc2626;
        }

        @media (max-width: 900px) {
            .sidebar { width: 80px; }
            .sidebar .brand, .sidebar-footer, .sidebar .menu li a span { display: none; }
            .main-content { margin-left: 80px; }
            .stats-grid, .action-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div>
            <div class="brand">
                🐾 Pet Tracker
            </div>
            <ul class="menu">
                <li><a href="admin_dashboard.php" class="active">📊 <span>Dashboard</span></a></li>
                <li><a href="view_users.php">👥 <span>Users</span></a></li>
                <li><a href="view_pet.php">🐶 <span>Pets</span></a></li>
                <li><a href="doctor_menu.php">🧑‍⚕️ <span>Doctors</span></a></li>
                <li><a href="admin_appointments.php">📝<span>Admin Appointments</span></a></li>

                <li><a href="vaccination_menu.php">💉 <span>Vaccinations</span></a></li>
                <li><a href="reports.php">📑 <span>Reports</span></a></li>
            </ul>
        </div>
        <div class="sidebar-footer">
            <div class="user-info">
                👤 <?php echo htmlspecialchars($admin_name); ?>
            </div>
            <a href="logout.php" class="btn-link btn-logout" style="display: block;">Logout</a>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        
        <div class="top-header">
            <h1>Admin Control Panel</h1>
            <div>Welcome back, <strong><?php echo htmlspecialchars($admin_name); ?></strong></div>
        </div>

        <div class="banner">
            <h2>System Overview</h2>
            <p>Manage user accounts, doctors, vaccination records, registered pets, and view system analytics.</p>
        </div>

        <!-- System Stats (Pets Card சேர்க்கப்பட்டுள்ளது) -->
        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total Users</h4>
                <h2><?php echo $totalUsers; ?></h2>
            </div>
            <div class="stat-card">
                <h4>Total Pets</h4>
                <h2><?php echo $totalPets; ?></h2>
            </div>
            <div class="stat-card">
                <h4>Available Doctors</h4>
                <h2><?php echo $totalDoctors; ?></h2>
            </div>
            <div class="stat-card">
                <h4>Vaccinations Given</h4>
                <h2><?php echo $totalVaccinations; ?></h2>
            </div>
        </div>

        <!-- Quick Access (Pets Action Card சேர்க்கப்பட்டுள்ளது) -->
        <div class="section-title">Quick Actions</div>

        <div class="action-grid">
            
            <div class="action-card">
                <div>
                    <div class="card-title">👥 Users</div>
                    <p>View and manage all registered user details and permissions.</p>
                </div>
                <a href="view_users.php" class="btn-link">View Users →</a>
            </div>

            <div class="action-card">
                <div>
                    <div class="card-title">🐶 Pets</div>
                    <p>View and manage registered pet profiles and details.</p>
                </div>
                <a href="view_pet.php" class="btn-link">Manage Pets →</a>
            </div>

            <div class="action-card">
                <div>
                    <div class="card-title">🧑‍⚕️ Doctors</div>
                    <p>Add, edit or remove veterinary doctor profiles.</p>
                </div>
                <a href="doctor_menu.php" class="btn-link">Manage Doctors →</a>
            </div>

            <div class="action-card">
                <div>
                    <div class="card-title">💉 Vaccinations</div>
                    <p>Manage vaccination schedules and history records.</p>
                </div>
                <a href="vaccination_menu.php" class="btn-link">Manage Records →</a>
            </div>

            <div class="action-card">
                <div>
                    <div class="card-title">📑 Reports</div>
                    <p>View system reports and overall health statistics.</p>
                </div>
                <a href="reports.php" class="btn-link">View Reports →</a>
            </div>

        </div>

    </div>

</body>
</html>