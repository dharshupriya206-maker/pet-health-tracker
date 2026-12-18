<?php
session_start();
include("db.php");

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM pets ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Pets - Pet Care</title>

<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    body { background: #fdf2f8; color: #4a044e; padding: 30px; min-height: 100vh; }
    .container { max-width: 1100px; margin: 0 auto; }
    
    /* Header Box */
    .header-box {
        display: flex; justify-content: space-between; align-items: center;
        background: white; padding: 20px 25px; border-radius: 12px;
        box-shadow: 0 4px 12px rgba(131, 24, 67, 0.05); border-left: 5px solid #ec4899; margin-bottom: 25px;
    }
    .header-box h2 { color: #831843; font-size: 22px; }

    /* Table Card Container */
    .table-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(131, 24, 67, 0.08); }
    
    table { width: 100%; border-collapse: collapse; }
    th { background: #831843; color: white; padding: 12px; font-size: 14px; text-align: center; }
    td { padding: 12px; border-bottom: 1px solid #fce7f3; text-align: center; font-size: 14px; vertical-align: middle; }
    tr:hover { background: #fdf2f8; }

    .pet-img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ec4899;
    }

    /* Buttons & Badges */
    .btn { background: #db2777; color: white; padding: 9px 16px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 13px; transition: 0.3s; }
    .btn:hover { background: #be185d; }
    
    .action-btn { padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 12px; font-weight: bold; display: inline-block; margin: 2px; }
    .edit { background: #fbcfe8; color: #831843; }
    .edit:hover { background: #f472b6; color: white; }
    .delete { background: #fef2f2; color: #ef4444; border: 1px solid #fecaca; }
    .delete:hover { background: #ef4444; color: white; }

    .badge { background: #fce7f3; color: #be185d; padding: 4px 10px; border-radius: 10px; font-size: 12px; font-weight: bold; }
</style>
</head>

<body>

<div class="container">

    <div class="header-box">
        <h2>🐶 Registered Pets List</h2>
        
        <a href="admin_dashboard.php" class="btn">← Back to Admin Dashboard</a>
        
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Pet Name</th>
                    <th>Breed</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Owner</th>
                    <th>Vaccination Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if(mysqli_num_rows($result) > 0)
                {
                    while($row = mysqli_fetch_assoc($result))
                    {
                ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($row['id']); ?></td>
                        <td>
                            <img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>" class="pet-img" alt="Pet Image" onerror="this.src='https://via.placeholder.com/60?text=Pet';">
                        </td>
                        <td><strong><?php echo htmlspecialchars($row['pet_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['breed']); ?></td>
                        <td><span class="badge"><?php echo htmlspecialchars($row['age']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['gender']); ?></td>
                        <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['vaccination_date']); ?></td>
                        <td>
                            <a href="edit_pet.php?id=<?php echo $row['id']; ?>" class="action-btn edit">Edit</a>
                            <a href="delete_pet.php?id=<?php echo $row['id']; ?>" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this pet?')">Delete</a>
                        </td>
                    </tr>
                <?php
                    }
                }
                else
                {
                    echo "<tr><td colspan='9' style='color:#9d174d;'>No pets found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>