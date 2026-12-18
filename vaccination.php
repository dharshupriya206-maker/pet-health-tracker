<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $date = $_POST['vaccination_date'];

    $sql = "UPDATE pets SET vaccination_date='$date' WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Vaccination Date Updated Successfully');</script>";
    }
    else
    {
        echo "<script>alert('Update Failed');</script>";
    }
}

$result = mysqli_query($conn,"SELECT * FROM pets");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vaccination Reminder</title>

<style>
 body {
    background:lightgray;
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    min-height: 70vh;
    margin: 0;
}

.container{
    width:90%;
    margin:30px auto;
    
    background:transparent;
}


h2{
    text-align:center;
    color:#0F172A;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    box-shadow:0 2px 8px rgba(0,0,0,0.2);
}

th,td{
    
    padding:10px;
    text-align:center;
    background:transparent;
}

th{
    background:#0F172A;
    
    color:white;
}

tr:nth-child(even){
    background:#f9f9f9;
}

.btn{
    display:inline-block;
    margin:20px 0;
    padding:10px 15px;
    background:#0F172A;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.btn:hover{
    background:lightgray;
}
</style>

</head>
<body>

<div class="container">

<h2>💉 Vaccination Reminder</h2>

<a href="dashboard.php" class="back">← Dashboard</a>

<table>

<tr>
<th>ID</th>
<th>Pet Name</th>
<th>Owner</th>
<th>Vaccination Date</th>
<th>Update</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>

<form method="POST">

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['pet_name']; ?></td>

<td><?php echo $row['owner_name']; ?></td>

<td>
<input type="date" name="vaccination_date"
value="<?php echo $row['vaccination_date']; ?>">
</td>

<td>
<input type="hidden" name="id"
value="<?php echo $row['id']; ?>">

<button type="submit"
name="update">Save</button>
</td>

</form>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>