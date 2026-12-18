<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin")
{
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Vaccination Module</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
}

.container{
    width:450px;
    margin:60px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 0 10px gray;
}

h2{
    color: #831843;
    margin-bottom:20px;
}

a{
    display:block;
    margin:15px;
    padding:12px;
    background: #831843;
    color:white;
    text-decoration:none;
    border-radius:5px;
    font-size:18px;
}

a:hover{
    background:transparent;
}

</style>

</head>

<body>

<div class="container">

<h2>💉 Vaccination Module</h2>

<a href="add_vaccination.php">➕ Add Vaccination</a>

<a href="view_vaccination.php">📋 View Vaccinations</a>

<a href="admin_dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>