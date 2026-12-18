<?php
session_start();
include("db.php");

if(isset($_POST['save'])){
    $pet_id = $_POST['pet_id'];
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);
    $record_date = $_POST['record_date'];

    $sql = "INSERT INTO health_records (pet_id, diagnosis, prescription, record_date) 
            VALUES ('$pet_id', '$diagnosis', '$prescription', '$record_date')";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Health Record Added Successfully'); window.location.href='dashboard.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Health Record</title></head>
<body style="font-family:Arial; padding:20px;">
<h2>Add Health Record</h2>
<form method="POST">
    <label>Pet:</label><br>
    <select name="pet_id" required>
        <option value="">Select Pet</option>
        <?php
        $res = mysqli_query($conn, "SELECT id, pet_name FROM pets");
        while($r = mysqli_fetch_assoc($res)) {
            echo "<option value='".$r['id']."'>".$r['pet_name']."</option>";
        }
        ?>
    </select><br><br>
    <label>Diagnosis / Condition:</label><br>
    <input type="text" name="diagnosis" required><br><br>
    <label>Prescription / Treatment:</label><br>
    <textarea name="prescription"></textarea><br><br>
    <label>Date:</label><br>
    <input type="date" name="record_date" required><br><br>
    <button type="submit" name="save">Save Record</button>
</form>
</body>
</html>