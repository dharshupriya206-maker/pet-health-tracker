<?php
session_start();
include("db.php");
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Update Process
if (isset($_POST['update'])) {
    $pet_name = $_POST['pet_name']; 
    $owner_name = $_POST['owner_name'];
    $doctor_name = $_POST['doctor_name']; 
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time']; 
    $reason = $_POST['reason'];

    $update_stmt = $conn->prepare("UPDATE appointments SET pet_name=?, owner_name=?, doctor_name=?, appointment_date=?, appointment_time=?, reason=? WHERE id=?");
    $update_stmt->bind_param("ssssssi", $pet_name, $owner_name, $doctor_name, $appointment_date, $appointment_time, $reason, $id);
    
    if ($update_stmt->execute()) { 
        echo "<script>alert('Appointment Updated Successfully'); window.location='view_appointments.php';</script>"; 
        exit(); 
    }
}

// Data Fetching Query
$stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    echo "<script>alert('Record Not Found!'); window.location='view_appointments.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Appointment</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background: #e2e8f0; color: #0f172a; min-height: 100vh; padding: 40px 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .banner { background: #0f172a; color: #fff; padding: 24px 30px; border-radius: 14px; margin-bottom: 24px; }
        .banner h1 { font-size: 22px; font-weight: 700; }
        .banner p { color: #94a3b8; font-size: 13px; margin-top: 4px; }
        .card { background: #fff; padding: 32px; border-radius: 14px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .full-width { grid-column: span 2; }
        label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        input, textarea { width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc; outline: none; transition: 0.2s; }
        textarea { resize: vertical; height: 90px; }
        input:focus, textarea:focus { border-color: #6366f1; background: #fff; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15); }
        .actions { grid-column: span 2; display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px; }
        .btn { padding: 10px 22px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; text-decoration: none; border: none; }
        .btn-submit { background: #0f172a; color: white; }
        .btn-submit:hover { background: #1e293b; }
        .btn-cancel { background: #f1f5f9; color: #475569; }
        .btn-cancel:hover { background: #e2e8f0; }
    </style>
</head>
<body>

<div class="container">
    <div class="banner">
        <h1>Edit Appointment</h1>
        <p>Modify consultation schedule and medical visit details.</p>
    </div>

    <div class="card">
        <form method="POST" class="form-grid">
            <div>
                <label>Pet Name</label>
                <input type="text" name="pet_name" value="<?php echo htmlspecialchars($row['pet_name'] ?? ''); ?>" required>
            </div>
            <div>
                <label>Owner Name</label>
                <input type="text" name="owner_name" value="<?php echo htmlspecialchars($row['owner_name'] ?? ''); ?>" required>
            </div>
            <div class="full-width">
                <label>Doctor Name</label>
                <input type="text" name="doctor_name" value="<?php echo htmlspecialchars($row['doctor_name'] ?? ''); ?>" required>
            </div>
            <div>
                <label>Appointment Date</label>
                <input type="date" name="appointment_date" value="<?php echo htmlspecialchars($row['appointment_date'] ?? ''); ?>" required>
            </div>
            <div>
                <label>Appointment Time</label>
                <input type="time" name="appointment_time" value="<?php echo htmlspecialchars($row['appointment_time'] ?? ''); ?>" required>
            </div>
            <div class="full-width">
                <label>Reason for Visit</label>
                <textarea name="reason"><?php echo htmlspecialchars($row['reason'] ?? ''); ?></textarea>
            </div>
            <div class="actions">
                <a href="view_appointments.php" class="btn btn-cancel">Cancel</a>
                <button type="submit" name="update" class="btn btn-submit">Update Appointment</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>