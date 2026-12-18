<?php
session_start();
include("db.php");

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

// LEFT JOIN query moolama pets & doctors table names-ah fetch panrom
$sql = "SELECT appointments.*, 
               pets.pet_name, 
               pets.owner_name, 
               doctors.doctor_name 
        FROM appointments 
        LEFT JOIN pets ON appointments.pet_id = pets.id 
        LEFT JOIN doctors ON appointments.doctor_id = doctors.id 
        ORDER BY appointments.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Appointments - Pet Health Tracker</title>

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
        min-height: 100vh;
        padding: 30px 0;
    }

    .container {
        width: 92%;
        max-width: 1100px;
        margin: 0 auto;
    }

    /* HEADER BANNER */
    .header-banner {
        background: #0f172a; /* Dark Navy Banner */
        color: white;
        padding: 20px 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-banner h2 {
        font-size: 22px;
    }

    /* TABLE STYLES */
    .table-responsive {
        background: white;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.08);
        overflow-x: auto;
        border: 1px solid #e2e8f0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    th {
        background: #0f172a;
        color: white;
        padding: 14px;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
    }

    td {
        padding: 12px 14px;
        font-size: 14px;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
        text-align: center;
        vertical-align: middle;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover {
        background: #f8fafc;
    }

    /* ACTION BUTTONS */
    .action-link {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
        margin: 2px;
        transition: 0.2s;
    }

    .edit {
        background: #e0f2fe;
        color: #0369a1;
    }

    .edit:hover {
        background: #0284c7;
        color: white;
    }

    .delete {
        background: #fef2f2;
        color: #dc2626;
    }

    .delete:hover {
        background: #dc2626;
        color: white;
    }

    /* FOOTER / BACK BUTTON */
    .back-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 11px 20px;
        background: #0f172a;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
    }

    .back-btn:hover {
        background: #1e293b;
    }
</style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header-banner">
        <h2>📋 Appointment List</h2>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pet Name</th>
                    <th>Owner Name</th>
                    <th>Doctor Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if($result && mysqli_num_rows($result) > 0)
            {
                while($row = mysqli_fetch_assoc($result))
                {
            ?>
                    <tr>
                        <td><strong>#<?php echo $row['id']; ?></strong></td>
                        <td><strong><?php echo !empty($row['pet_name']) ? htmlspecialchars($row['pet_name']) : '-'; ?></strong></td>
                        <td><?php echo !empty($row['owner_name']) ? htmlspecialchars($row['owner_name']) : '-'; ?></td>
                        <td><?php echo !empty($row['doctor_name']) ? htmlspecialchars($row['doctor_name']) : '-'; ?></td>
                        <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
                        <td><?php echo !empty($row['reason']) ? htmlspecialchars($row['reason']) : '-'; ?></td>
                        <td>
                            <a class="action-link edit" href="edit_appointment.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="action-link delete" href="delete_appointment.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this appointment?')">Delete</a>
                        </td>
                    </tr>
            <?php
                }
            }
            else
            {
                echo "<tr><td colspan='8' style='padding:30px; color:#64748b;'>No appointments found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <!-- BACK BUTTON -->
    <a href="appointment_menu.php" class="back-btn">← Back to Appointment Menu</a>

</div>

</body>
</html>