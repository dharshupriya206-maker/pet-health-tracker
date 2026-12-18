<?php
include("db.php");

$id=$_GET['id'];

mysqli_query($conn,"UPDATE reminders SET status='Completed' WHERE id='$id'");

header("Location: dashboard.php");
exit();
?>