<?php
$conn = mysqli_connect("localhost","root","","pettrack");

if(!$conn){
    die("Database Connection Failed : ".mysqli_connect_error());
}
?>