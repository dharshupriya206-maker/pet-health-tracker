<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin")
{
    header("Location: dashboard.php");
    exit();
}

include("db.php");

if(isset($_POST['save']))
{
    $doctor_name = mysqli_real_escape_string($conn, $_POST['doctor_name']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $clinic_name = mysqli_real_escape_string($conn, $_POST['clinic_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "INSERT INTO doctors (doctor_name, specialization, clinic_name, phone, address)
            VALUES ('$doctor_name', '$specialization', '$clinic_name', '$phone', '$address')";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>alert('Doctor Added Successfully'); window.location.href='view_doctor.php';</script>";
    }
    else
    {
        echo "<script>alert('Error adding doctor');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Doctor - Admin Panel</title>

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
            padding: 20px 0;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(131, 24, 67, 0.08);
            border-top: 5px solid #ec4899;
        }

        .container h2 {
            color: #831843; /* Dark Rose */
            font-size: 22px;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #fbcfe8;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            color: #4a044e;
            background: #fff;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            border-color: #ec4899;
            box-shadow: 0 0 5px rgba(236, 72, 153, 0.3);
        }

        textarea {
            resize: vertical;
            height: 90px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #db2777; /* Pink Accent */
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 5px;
        }

        button:hover {
            background: #be185d;
        }

        .back-btn {
            display: block;
            text-align: center;
            background: #fbcfe8;
            color: #831843;
            text-decoration: none;
            padding: 11px;
            border-radius: 8px;
            margin-top: 12px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #f472b6;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>➕ Add New Doctor</h2>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="doctor_name" placeholder="Doctor Name" required>
        </div>

        <div class="form-group">
            <input type="text" name="specialization" placeholder="Specialization" required>
        </div>

        <div class="form-group">
            <input type="text" name="clinic_name" placeholder="Clinic Name" required>
        </div>

        <div class="form-group">
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>

        <div class="form-group">
            <textarea name="address" placeholder="Address" required></textarea>
        </div>

        <button type="submit" name="save">Add Doctor</button>
        <a href="doctor_menu.php" class="back-btn">← Back to Doctors Menu</a>
    </form>

</div>

</body>
</html>