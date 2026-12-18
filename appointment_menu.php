<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointment Module - Pet Health Tracker</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f1f5f9; /* Dashboard Light Background */
        color: #0f172a;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .container {
        width: 100%;
        max-width: 420px;
        background: white;
        padding: 35px 30px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        border: 1px solid #e2e8f0;
        border-top: 5px solid #0f172a; /* Top Accent */
    }

    .header-icon {
        font-size: 40px;
        margin-bottom: 10px;
    }

    h2 {
        color: #0f172a;
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 25px;
    }

    .menu-btn {
        display: block;
        margin-bottom: 14px;
        padding: 13px;
        background: #0f172a; /* Dark Navy Accent */
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: bold;
        transition: all 0.3s ease;
        border: 1px solid #0f172a;
    }

    .menu-btn:hover {
        background: #1e293b;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
    }

    .back-btn {
        background: #e2e8f0;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        margin-bottom: 0;
    }

    .back-btn:hover {
        background: #cbd5e1;
        color: #0f172a;
    }
</style>

</head>

<body>

<div class="container">

    <div class="header-icon">📅</div>
    <h2>Appointment Module</h2>

    <a href="appointment.php" class="menu-btn">📅 Book Appointment</a>
    <a href="view_appointments.php" class="menu-btn">📋 View Appointments</a>
    <a href="dashboard.php" class="menu-btn back-btn">⬅ Back to Dashboard</a>

</div>

</body>
</html>