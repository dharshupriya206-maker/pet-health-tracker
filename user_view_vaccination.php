<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include("db.php");

/* ================= VACCINATION DETAILS ================= */

$sql = "SELECT *
        FROM vaccinations
        ORDER BY next_due_date ASC";

$result = mysqli_query($conn,$sql);

if(!$result)
{
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Vaccinations</title>

<style>
body{
    font-family:Arial;
    background:#f5f5f5;
}
.container{
    width:90%;
    margin:30px auto;
}
h2{
    text-align:center;
    color:#ff914d;
}
table{
    width:100%;
    border-collapse:collapse;
    background:white;
}
th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}
th{
    background:#ff914d;
    color:white;
}
a{
    text-decoration:none;
    background:#ff914d;
    color:white;
    padding:10px 20px;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="container">

<h2>Vaccination Details</h2>

<table>

<tr>
    <th>Pet Name</th>
    <th>Vaccine Name</th>
    <th>Vaccination Date</th>
    <th>Next Due Date</th>
    <th>Status</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo htmlspecialchars($row['pet_name']); ?></td>

<td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>

<td><?php echo htmlspecialchars($row['vaccination_date']); ?></td>

<td><?php echo htmlspecialchars($row['next_due_date']); ?></td>

<td><?php echo htmlspecialchars($row['status']); ?></td>

</tr>

<?php
}
?>

</table>

<br><br>

<center>
<a href="dashboard.php">⬅ Back to Dashboard</a>
</center>

</div>

</body>
</html>