<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin")
{
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Doctors</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f5f5f5;
}

.container{
    width:450px;
    margin:60px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
    text-align:center;
}

h2{
    color:#ff914d;
    margin-bottom:20px;
}

a{
    display:block;
    text-decoration:none;
    color:white;
    background:#ff914d;
    padding:12px;
    margin:12px 0;
    border-radius:6px;
    font-size:18px;
}

a:hover{
    background:#ff6b00;
}
</style>

</head>
<body>

<div class="container">

<h2>Manage Doctors</h2>

<a href="add_doctor.php">➕ Add Doctor</a>

<a href="view_doctor.php">👨‍⚕️ View Doctors</a>



<a href="admin_dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>