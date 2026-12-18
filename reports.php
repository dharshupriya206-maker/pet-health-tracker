<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin")
{
    header("Location: dashboard.php");
    exit();
}

include("db.php");

$users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='user'"));
$pets = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pets"));
$doctors = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM doctors"));
$appointments = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM appointments"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Reports - Admin Panel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fdf2f8; /* Soft Pink Background */
            color: #4a044e;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Header Box */
        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(131, 24, 67, 0.05);
            border-left: 5px solid #ec4899;
            margin-bottom: 25px;
        }
        

        .header-box h2 {
            color: #831843; /* Dark Rose */
            font-size: 22px;
        }

        .btn-back {
            display: inline-block;
            text-decoration: none;
            color: white;
            background: #db2777; /* Pink Accent */
            padding: 9px 16px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #be185d;
        }

        /* Quick Grid Overview */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 18px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(131, 24, 67, 0.05);
            border-top: 4px solid #ec4899;
        }

        .stat-card h4 {
            color: #9d174d;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .stat-card h2 {
            font-size: 24px;
            color: #831843;
        }

        /* Report Table Card */
        .table-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(131, 24, 67, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #831843; /* Dark Rose Header */
            color: white;
            padding: 12px;
            font-size: 14px;
            text-align: center;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #fce7f3;
            text-align: center;
            font-size: 14px;
        }

        tr:hover {
            background: #fdf2f8;
        }

        .count-badge {
            background: #fbcfe8;
            color: #831843;
            padding: 4px 12px;
            border-radius: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header-box">
        <h2>📊 Project Reports Summary</h2>
        <a href="admin_dashboard.php" class="btn-back">← Back to Dashboard</a>
    </div>

    <!-- Quick Stats Overview Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <h4>Total Users</h4>
            <h2><?php echo $users; ?></h2>
        </div>
        <div class="stat-card">
            <h4>Total Pets</h4>
            <h2><?php echo $pets; ?></h2>
        </div>
        <div class="stat-card">
            <h4>Total Doctors</h4>
            <h2><?php echo $doctors; ?></h2>
        </div>
        <div class="stat-card">
            <h4>Appointments</h4>
            <h2><?php echo $appointments; ?></h2>
        </div>
    </div>

    <!-- Summary Data Table -->
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Module Name</th>
                    <th>Total Registered Count</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>👥 Total Users</strong></td>
                    <td><span class="count-badge"><?php echo $users; ?></span></td>
                </tr>
                <tr>
                    <td><strong>🐾 Total Pets</strong></td>
                    <td><span class="count-badge"><?php echo $pets; ?></span></td>
                </tr>
                <tr>
                    <td><strong>👨‍⚕️ Total Doctors</strong></td>
                    <td><span class="count-badge"><?php echo $doctors; ?></span></td>
                </tr>
                <tr>
                    <td><strong>📅 Total Appointments</strong></td>
                    <td><span class="count-badge"><?php echo $appointments; ?></span></td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>