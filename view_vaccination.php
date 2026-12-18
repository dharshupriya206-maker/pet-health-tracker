<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin")
{
    header("Location: dashboard.php");
    exit();
}

include("db.php");

/* Get Vaccination Records */
$sql = "SELECT 
            v.id ,
            v.pet_id,
            v.vaccine_name,
            v.vaccination_date,
            v.next_due_date,
            v.status,
            p.pet_name
        FROM vaccinations v
        INNER JOIN pets p ON v.pet_id = p.id
        ORDER BY v.next_due_date ASC";

$result = mysqli_query($conn, $sql);

if(!$result)
{
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Vaccinations</title>

<style>

*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f5f5f5;
}

.container{
    width:90%;
    max-width:1200px;
    margin:30px auto;
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#831843;
}

.table-box{
    width:100%;
    overflow-x:auto;
    background:white;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:800px;
}

th,
td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

th{
    background:#831843;
    color:white;
}

tr:nth-child(even){
    background:#f9f9f9;
}

tr:hover{
    background:#f1f1f1;
}

/* Status */

.status{
    padding:5px 10px;
    border-radius:15px;
    font-weight:bold;
}

.pending{
    background:#fff3cd;
    color:#856404;
}

.completed{
    background:#d4edda;
    color:#155724;
}

/* Buttons */

.action-btn{
    padding:7px 12px;
    text-decoration:none;
    color:white;
    border-radius:5px;
    display:inline-block;
    margin:2px;
    font-size:14px;
}

.edit{
    background:green;
}

.edit:hover{
    background:#006400;
}

.delete{
    background:red;
}

.delete:hover{
    background:#b30000;
}

.back-btn{
    display:inline-block;
    background:#831843;
    padding:10px 20px;
    text-decoration:none;
    color:white;
    border-radius:5px;
}

.back-btn:hover{
    background:transparent;
}

.no-data{
    padding:20px;
    text-align:center;
    color:#777;
}

</style>

</head>

<body>

<div class="container">

<h2>Vaccination List</h2>

<div class="table-box">

<table>

<tr>
    <th>ID</th>
    <th>Pet Name</th>
    <th>Vaccine</th>
    <th>Vaccination Date</th>
    <th>Next Due Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
        
        $statusClass = "";

        if($row['status'] == "Completed")
        {
            $statusClass = "completed";
        }
        else
        {
            $statusClass = "pending";
        }
?>

<tr>

<td>
    <?php echo $row['id']; ?>
</td>

<td>
    <?php echo htmlspecialchars($row['pet_name']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['vaccine_name']); ?>
</td>

<td>
    <?php echo date("d-m-Y", strtotime($row['vaccination_date'])); ?>
</td>

<td>
    <?php echo date("d-m-Y", strtotime($row['next_due_date'])); ?>
</td>

<td>
    <span class="status <?php echo $statusClass; ?>">
        <?php echo htmlspecialchars($row['status']); ?>
    </span>
</td>

<td>

<a class="action-btn edit"
   href="edit_vaccination.php?id=<?php echo $row['id']; ?>">
   Edit
</a>

<a class="action-btn delete"
   href="delete_vaccination.php?id=<?php echo $row['id']; ?>"
   onclick="return confirm('Are you sure you want to delete this vaccination?');">
   Delete
</a>

</td>

</tr>

<?php
    }
}
else
{
?>

<tr>
    <td colspan="7" class="no-data">
        No Vaccination Records Found.
    </td>
</tr>

<?php
}
?>

</table>

</div>

<br>

<center>

<a class="back-btn" href="vaccination_menu.php">
    ⬅ Back to Vaccination Menu
</a>

</center>

</div>

</body>

</html>