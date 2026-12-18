<?php
session_start();
include("db.php");

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

// Fetch Pets for Dropdown
$pets_query = "SELECT id, pet_name, owner_name FROM pets";
$pets_result = mysqli_query($conn, $pets_query);

// Fetch Doctors for Dropdown
$doctors_query = "SELECT id, doctor_name FROM doctors";
$doctors_result = mysqli_query($conn, $doctors_query);

$message = "";

if(isset($_POST['book']))
{
    $pet_id = mysqli_real_escape_string($conn, $_POST['pet_id']);
    $doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $appointment_time = mysqli_real_escape_string($conn, $_POST['appointment_time']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    if(!empty($pet_id) && !empty($doctor_id))
    {
        $sql = "INSERT INTO appointments 
        (pet_id, doctor_id, appointment_date, appointment_time, reason) 
        VALUES 
        ('$pet_id', '$doctor_id', '$appointment_date', '$appointment_time', '$reason')";

        if(mysqli_query($conn, $sql))
        {
            $message = "<div class='alert success'>Appointment Booked Successfully!</div>";
        }
        else
        {
            $message = "<div class='alert error'>Database Error: " . mysqli_error($conn) . "</div>";
        }
    }
    else
    {
        $message = "<div class='alert error'>Please select both Pet and Doctor!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment - Pet Health Tracker</title>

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
        padding: 30px 0;
    }

    .container {
        width: 100%;
        max-width: 480px;
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        border: 1px solid #e2e8f0;
    }

    .header-banner {
        background: #0f172a; /* Dark Navy Header */
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 20px;
    }

    .header-banner h2 {
        font-size: 20px;
        font-weight: bold;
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

    .form-group {
        margin-bottom: 14px;
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 14px;
    }

    input, select, textarea {
        width: 100%;
        padding: 11px 14px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        transition: 0.3s;
    }

    textarea {
        resize: vertical;
        height: 80px;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #0f172a;
        background: white;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1);
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        margin-top: 10px;
        background: #0f172a;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit:hover {
        background: #1e293b;
    }

    .back-btn {
        display: block;
        text-align: center;
        background: #e2e8f0;
        color: #0f172a;
        text-decoration: none;
        padding: 11px;
        border-radius: 8px;
        margin-top: 12px;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
    }

    .back-btn:hover {
        background: #cbd5e1;
    }
</style>
</head>

<body>

<div class="container">

    <div class="header-banner">
        <h2>📅 Book Appointment</h2>
    </div>

    <?php echo $message; ?>

    <form method="POST">

        <div class="form-group">
            <label>Select Pet & Owner</label>
            <select name="pet_id" required>
                <option value="">-- Select Pet --</option>
                <?php 
                if($pets_result && mysqli_num_rows($pets_result) > 0) {
                    while($pet = mysqli_fetch_assoc($pets_result)) {
                        echo "<option value='" . $pet['id'] . "'>" . htmlspecialchars($pet['pet_name']) . " (Owner: " . htmlspecialchars($pet['owner_name']) . ")</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Select Doctor</label>
            <select name="doctor_id" required>
                <option value="">-- Select Doctor --</option>
                <?php 
                if($doctors_result && mysqli_num_rows($doctors_result) > 0) {
                    while($doc = mysqli_fetch_assoc($doctors_result)) {
                        echo "<option value='" . $doc['id'] . "'>" . htmlspecialchars($doc['doctor_name']) . "</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Appointment Date</label>
            <input type="date" name="appointment_date" required>
        </div>

        <div class="form-group">
            <label>Appointment Time</label>
            <input type="time" name="appointment_time" required>
        </div>

        <div class="form-group">
            <label>Reason</label>
            <textarea name="reason" placeholder="Enter reason for appointment..."></textarea>
        </div>

        <button type="submit" name="book" class="btn-submit">Book Appointment</button>
        <a href="appointment_menu.php" class="back-btn">← Back to Appointment Menu</a>

    </form>

</div>

</body>
</html>