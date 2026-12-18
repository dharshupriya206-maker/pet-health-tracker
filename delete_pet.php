<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: loginn.php");
    exit();
}

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "DELETE FROM pets WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Pet Deleted Successfully');
        window.location='view_pets.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Delete Failed');
        window.location='view_pets.php';
        </script>";
    }
}
?>