<?php
session_start();
include("db.php");

// Check if admin is logged in (optional role check based on your project)
if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

$message = "";

// Handle Accept / Reject Action
if(isset($_POST['action'], $_POST['appointment_id'])) {
    $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);
    $action = mysqli_real_escape_string($conn, $_POST['action']); // 'Accepted' or 'Rejected'

    if(in_array($action, ['Accepted', 'Rejected'])) {
        $update_sql = "UPDATE appointments SET status = '$action' WHERE id = '$appointment_id'";
        if(mysqli_query($conn, $update_sql)) {
            $message = "<div class='alert success'>Appointment has been " . strtolower($action) . " successfully!</div>";
        } else {
            $message = "<div class='alert error'>Error updating status: " . mysqli_error($conn) . "</div>";
        }
    }
}

// Fetch all appointments with Pet details and Doctor details using SQL JOIN
$query = "SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status, 
                 p.pet_name, p.owner_name, 
                 d.doctor_name 
          FROM appointments a
          JOIN pets p ON a.pet_id = p.id
          JOIN doctors d ON a.doctor_id = d.id
          ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Manage Appointments</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f1f5f9;
        color: #0f172a;
        padding: 30px;
    }

    .container {
        max-width: 1100px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        border: 1px solid #e2e8f0;
    }

    .header-banner {
        background: #0f172a;
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .header-banner h2 {
        font-size: 20px;
    }

    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-size: 14px;
        font-weight: bold;
    }

    .success {
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .error {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        padding: 12px 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
    }

    th {
        background-color: #f8fafc;
        color: #334155;
        font-weight: bold;
    }

    tr:hover {
        background-color: #f8fafc;
    }

    .badge {
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: bold;
        font-size: 12px;
    }
    .badge-pending { background: #fef3c7; color: #d97706; }
    .badge-accepted { background: #f0fdf4; color: #166534; }
    .badge-rejected { background: #fef2f2; color: #dc2626; }

    .btn {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        font-size: 12px;
        color: white;
        transition: 0.3s;
    }
    .btn-accept { background: #16a34a; }
    .btn-accept:hover { background: #15803d; }
    .btn-reject { background: #dc2626; }
    .btn-reject:hover { background: #b91c1c; }

    .back-btn {
        display: inline-block;
        background: #e2e8f0;
        color: #0f172a;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: bold;
    }
    .back-btn:hover { background: #cbd5e1; }
</style>
</head>
<body>

<div class="container">

    <div class="header-banner">
        <h2>🛠️ Admin Panel - Manage Appointments</h2>
        <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <?php echo $message; ?>

    <table>
        <thead>
            <tr>
                <th>Pet & Owner</th>
                <th>Doctor</th>
                <th>Date & Time</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $status = $row['status'] ? $row['status'] : 'Pending';
                    $badgeClass = 'badge-pending';
                    if($status == 'Accepted') $badgeClass = 'badge-accepted';
                    if($status == 'Rejected') $badgeClass = 'badge-rejected';
            ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($row['pet_name']); ?></strong><br>
                        <small style="color: #64748b;">Owner: <?php echo htmlspecialchars($row['owner_name']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                    <td>
                        <?php echo htmlspecialchars($row['appointment_date']); ?><br>
                        <small style="color: #64748b;"><?php echo htmlspecialchars($row['appointment_time']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($row['reason'] ? $row['reason'] : 'N/A'); ?></td>
                    <td>
                        <span class="badge <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                    </td>
                    <td>
                        <?php if($status == 'Pending'): ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="action" value="Accepted" class="btn btn-accept">Accept</button>
                                <button type="submit" name="action" value="Rejected" class="btn btn-reject">Reject</button>
                            </form>
                        <?php else: ?>
                            <span style="font-size: 13px; color: #64748b; font-weight: bold;">Completed</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='6' style='text-align: center; color: #64748b; padding: 20px;'>No appointment requests found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</div>

</body>
</html>