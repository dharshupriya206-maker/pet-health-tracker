<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin")
{
    header("Location: dashboard.php");
    exit();
}

include("db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM vaccinations WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $pet_id = $_POST['pet_id'];
    $vaccine_name = $_POST['vaccine_name'];
    $vaccination_date = $_POST['vaccination_date'];
    $next_due_date = $_POST['next_due_date'];
    $status = $_POST['status'];

    $sql = "UPDATE vaccinations SET
    pet_id='$pet_id',
    vaccine_name='$vaccine_name',
    vaccination_date='$vaccination_date',
    next_due_date='$next_due_date',
    status='$status'
    WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Vaccination Updated Successfully');
        window.location='view_vaccination.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Vaccination</title>

<style>
body{
font-family:Arial;
background:#f2f2f2;
}
.container{
width:450px;
margin:40px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px gray;
}
input,select{
width:100%;
padding:10px;
margin:10px 0;
}
button{
width:100%;
padding:10px;
background:green;
color:white;
border:none;
cursor:pointer;
}
</style>

</head>
<body>

<div class="container">

<h2>Edit Vaccination</h2>

<form method="POST">

<label>Pet</label>

<select name="pet_id">

<?php
$pets=mysqli_query($conn,"SELECT * FROM pets");

while($pet=mysqli_fetch_assoc($pets))
{
?>

<option value="<?php echo $pet['id']; ?>"
<?php if($pet['id']==$row['pet_id']) echo "selected"; ?>>

<?php echo $pet['pet_name']; ?>

</option>

<?php
}
?>

</select>

<input type="text" name="vaccine_name"
value="<?php echo $row['vaccine_name']; ?>" required>

<input type="date" name="vaccination_date"
value="<?php echo $row['vaccination_date']; ?>" required>

<input type="date" name="next_due_date"
value="<?php echo $row['next_due_date']; ?>" required>

<select name="status">

<option <?php if($row['status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option <?php if($row['status']=="Completed") echo "selected"; ?>>
Completed
</option>

</select>

<button type="submit" name="update">
Update Vaccination
</button>

</form>

</div>

</body>
</html>