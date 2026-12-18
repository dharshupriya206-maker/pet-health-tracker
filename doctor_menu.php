<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    header("Location: dashboard.php");
    exit();
}

include("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors Module - Admin Panel</title>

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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(131, 24, 67, 0.08);
            border-top: 5px solid #ec4899;
        }

        .icon-header {
            font-size: 40px;
            margin-bottom: 10px;
        }

        h2 {
            color: #831843; /* Dark Rose */
            font-size: 24px;
            margin-bottom: 25px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
            padding: 14px;
            background: #db2777; /* Pink Accent */
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            transition: 0.3s;
        }

        .menu-link:hover {
            background: #be185d;
        }

        .btn-back {
            background: #fbcfe8;
            color: #831843;
        }

        .btn-back:hover {
            background: #f472b6;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="icon-header">🧑‍⚕️</div>
    <h2>Doctors Module</h2>


    <a href="add_doctor.php" class="menu-link">➕ Add New Doctor</a>
        <a href="view_doctors.php" class="menu-link">📋 View Doctors List</a>
    <a href="admin_dashboard.php" class="menu-link btn-back">← Back to Dashboard</a>

</div>

</body>
</html>