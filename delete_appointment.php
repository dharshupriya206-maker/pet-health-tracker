<?php
include("db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "DELETE FROM appointments WHERE id='$id'";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>alert('Appointment Deleted Successfully');</script>";
        echo "<script>window.location='view_appointments.php';</script>";
    }
    else
    {
        echo "<script>alert('Delete Failed');</script>";
    }
}
?>