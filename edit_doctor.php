<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin")
{
    header("Location: dashboard.php");
    exit();
}

include("db.php");

// Check ID
if(!isset($_GET['id']))
{
    die("Doctor ID not found");
}

$id = $_GET['id'];

// Fetch doctor details
$sql = "SELECT * FROM doctors WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0)
{
    die("Doctor not found");
}

$row = mysqli_fetch_assoc($result);

// Update doctor
if(isset($_POST['update']))
{
    $doctor_name = $_POST['doctor_name'];
    $specialization = $_POST['specialization'];
    $clinic_name = $_POST['clinic_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $update = "UPDATE doctors SET
        doctor_name='$doctor_name',
        specialization='$specialization',
        clinic_name='$clinic_name',
        phone='$phone',
        address='$address'
        WHERE id='$id'";

    if(mysqli_query($conn, $update))
    {
        echo "<script>
        alert('Doctor Updated Successfully');
        window.location='view_doctor.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Doctor</title>

    <style>
        body{
            font-family:Arial;
            background:#f2f2f2;
        }

        .container{
            width:450px;
            margin:40px auto;
            background:#fff;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
        }

        h2{
            text-align:center;
            color:#be185d;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin:10px 0;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:10px;
            background:#be185d;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:darkgreen;
        }

        .back{
            display:inline-block;
            margin-top:15px;
            text-decoration:none;
            color:white;
            background:#666;
            padding:10px 15px;
            border-radius:5px;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Edit Doctor</h2>

<form method="POST">

<input type="text" name="doctor_name" value="<?php echo $row['doctor_name']; ?>" required>

<input type="text" name="specialization" value="<?php echo $row['specialization']; ?>" required>


<input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>

<textarea name="address" required><?php echo $row['address']; ?></textarea>

<button type="submit" name="update">Update Doctor</button>

</form>

<br>

<a href="view_doctors.php" class="back">← Back to View Doctors</a>

</div>

</body>
</html>