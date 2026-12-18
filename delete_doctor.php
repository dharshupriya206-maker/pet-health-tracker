<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin")
{
    header("Location: dashboard.php");
    exit();
}

include("db.php");


// Check whether ID is received
if(isset($_GET['id']))
{
    $id = $_GET['id'];

    // Delete doctor record
    $sql = "DELETE FROM doctors WHERE id='$id'";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>
                alert('Doctor Deleted Successfully');
                window.location='view_doctor.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Failed to Delete Doctor');
                window.location='view_doctor.php';
              </script>";
    }
}
else
{
    header("Location: view_doctors.php");
    exit();
}
?>