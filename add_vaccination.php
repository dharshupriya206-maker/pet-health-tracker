<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin")
{
    header("Location: dashboard.php");
    exit();
}

include("db.php");

if(isset($_POST['save']))
{
    $pet_id = mysqli_real_escape_string($conn, $_POST['pet_id']);
    $vaccine_name = mysqli_real_escape_string($conn, $_POST['vaccine_name']);
    $vaccination_date = mysqli_real_escape_string($conn, $_POST['vaccination_date']);
    $next_due_date = mysqli_real_escape_string($conn, $_POST['next_due_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    /* Get Pet Name and User ID */
    $petQuery = mysqli_query($conn, "
        SELECT id, pet_name, user_id
        FROM pets
        WHERE id = '$pet_id'
    ");

    if(mysqli_num_rows($petQuery) == 0)
    {
        echo "<script>alert('Invalid Pet Selected');</script>";
    }
    else
    {
        $petData = mysqli_fetch_assoc($petQuery);

        $pet_name = $petData['pet_name'];
        $user_id = $petData['user_id'];

        /* 1. Save Vaccination */
        $sql = "INSERT INTO vaccinations
        (pet_id, vaccine_name, vaccination_date, next_due_date, status)
        VALUES
        ('$pet_id', '$vaccine_name', '$vaccination_date', '$next_due_date', '$status')";

        if(mysqli_query($conn, $sql))
        {
            /* 2. Automatically Create Reminder */

            $reminderText = $vaccine_name . " vaccination";

            $reminderQuery = "INSERT INTO reminder
            (user_id, pet_name, reminder_text, reminder_date, status)
            VALUES
            ('$user_id', '$pet_name', '$reminderText', '$next_due_date', 'Pending')";

            if(mysqli_query($conn, $reminderQuery))
            {
                echo "<script>
                    alert('Vaccination Added Successfully and Reminder Created');
                    window.location.href='vaccination_menu.php';
                </script>";
            }
            else
            {
                echo "<script>
                    alert('Vaccination Added, but Reminder Creation Failed: " . mysqli_error($conn) . "');
                    window.location.href='vaccination_menu.php';
                </script>";
            }
        }
        else
        {
            echo "<script>
                alert('Error: " . mysqli_error($conn) . "');
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Vaccination</title>

<style>

body{
    font-family:Arial, sans-serif;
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

h2{
    text-align:center;
    color:#333;
}

input,
select{
    width:100%;
    padding:10px;
    margin:10px 0;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:10px;
    background:orangered;
    color:white;
    border:none;
    cursor:pointer;
    font-weight:bold;
    border-radius:5px;
}

button:hover{
    background:green;
}

.back-btn{
    display:inline-block;
    margin-top:15px;
    color:#333;
    text-decoration:none;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>Add Vaccination</h2>

<form method="POST">

<label>Pet</label>

<select name="pet_id" required>

<option value="">Select Pet</option>

<?php

$result = mysqli_query($conn, "SELECT id, pet_name FROM pets ORDER BY pet_name ASC");

while($row = mysqli_fetch_assoc($result))
{
?>

<option value="<?php echo $row['id']; ?>">
    <?php echo htmlspecialchars($row['pet_name']); ?>
</option>

<?php
}
?>

</select>


<label>Vaccine Name</label>

<input
    type="text"
    name="vaccine_name"
    placeholder="Enter vaccine name"
    required
>


<label>Vaccination Date</label>

<input
    type="date"
    name="vaccination_date"
    required
>


<label>Next Due Date</label>

<input
    type="date"
    name="next_due_date"
    required
>


<label>Status</label>

<select name="status">

<option value="Pending">Pending</option>
<option value="Completed">Completed</option>

</select>


<button type="submit" name="save">
    Save
</button>

</form>

<center>

<a href="vaccination_menu.php" class="back-btn">
    ⬅ Back to Vaccination Menu
</a>

</center>

</div>

</body>
</html>