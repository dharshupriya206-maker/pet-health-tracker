<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include("db.php");

$message = "";

if(isset($_POST['add_pet'])){

    $user_id = $_SESSION['user_id']; 
    $pet_name = mysqli_real_escape_string($conn, $_POST['pet_name']);
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $owner_name = mysqli_real_escape_string($conn, $_POST['owner_name']);
    $vaccination_date = mysqli_real_escape_string($conn, $_POST['vaccination_date']);
    
    $photo = $_FILES['photo']['name'];
    $temp = $_FILES['photo']['tmp_name'];

    move_uploaded_file($temp, "uploads/".$photo);

    $sql = "INSERT INTO pets 
    (pet_name, breed, age, gender, owner_name, vaccination_date, photo, user_id) 
    VALUES 
    ('$pet_name', '$breed', '$age', '$gender', '$owner_name', '$vaccination_date', '$photo', '$user_id')";

    if(mysqli_query($conn, $sql)){
        $message = "Pet Added Successfully!";
    }else{
        $message = "Failed to Add Pet: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Pet - Pet Health Tracker</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f1f5f9; /* Dashboard Light Background */
        color: #0f172a;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 30px 0;
    }

    .container {
        width: 100%;
        max-width: 480px;
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        border: 1px solid #e2e8f0;
    }

    .header-banner {
        background: #0f172a; /* Dashboard Banner Color */
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 20px;
    }

    .header-banner h2 {
        font-size: 20px;
        font-weight: bold;
    }

    .success {
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-size: 14px;
        font-weight: bold;
    }

    .form-group {
        margin-bottom: 14px;
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 14px;
    }

    input, select {
        width: 100%;
        padding: 11px 14px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        transition: 0.3s;
    }

    input:focus, select:focus {
        border-color: #0f172a;
        background: white;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1);
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        margin-top: 15px;
        background: #0f172a; /* Dark Navy Button */
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit:hover {
        background: #1e293b;
    }

    .back-btn {
        display: block;
        text-align: center;
        background: #e2e8f0;
        color: #0f172a;
        text-decoration: none;
        padding: 11px;
        border-radius: 8px;
        margin-top: 12px;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
    }

    .back-btn:hover {
        background: #cbd5e1;
    }
</style>
</head>

<body>

<div class="container">

    <div class="header-banner">
        <h2>🐾 Add New Pet</h2>
    </div>

    <?php if($message != ""): ?>
        <div class="success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Pet Name</label>
            <input type="text" name="pet_name" placeholder="Enter pet name" required>
        </div>

        <div class="form-group">
            <label>Breed</label>
            <input type="text" name="breed" placeholder="Enter breed" required>
        </div>

        <div class="form-group">
            <label>Age</label>
            <input type="number" name="age" min="0" placeholder="Enter age" required>
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>

        <div class="form-group">
            <label>Owner Name</label>
            <input type="text" name="owner_name" placeholder="Enter owner name" required>
        </div>

        <div class="form-group">
            <label>Vaccination Date</label>
            <input type="date" name="vaccination_date" required>
        </div>
        
        <div class="form-group">
            <label>Pet Photo</label>
            <input type="file" name="photo" accept="image/*" required>
        </div>

        <button type="submit" name="add_pet" class="btn-submit">Add Pet</button>
        <a href="pet_menu.php" class="back-btn">← Back to Pet Menu</a>

    </form>

</div>

</body>
</html>