<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin")
{
    header("Location: dashboard.php");
    exit();
}

include("db.php");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM vaccinations WHERE id='$id'");

header("Location:view_vaccination.php");
exit();
?>