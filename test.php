<?php
$conn = mysqli_connect("localhost","root","","pettrack");

if($conn){
    echo "Database Connected Successfully";
}else{
    echo "Connection Failed";
}
?>