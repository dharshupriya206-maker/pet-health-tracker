<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Logged-in user oda pets mattum fetch pannum
$sql = "SELECT * FROM pets WHERE user_id = '$user_id' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Pets - Pet Health Tracker</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f1f5f9;
        color: #0f172a;
        min-height: 100vh;
        padding: 30px 0;
    }

    .container {
        width: 92%;
        max-width: 1100px;
        margin: 0 auto;
    }

    /* HEADER BANNER */
    .header-banner {
        background: #0f172a;
        color: white;
        padding: 20px 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-banner h2 {
        font-size: 22px;
    }

    /* TABLE STYLES */
    .table-responsive {
        background: white;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.08);
        overflow-x: auto;
        border: 1px solid #e2e8f0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    th {
        background: #0f172a;
        color: white;
        padding: 14px;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
    }

    td {
        padding: 12px 14px;
        font-size: 14px;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
        text-align: center;
        vertical-align: middle;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover {
        background: #f8fafc;
    }

    .pet-img {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #cbd5e1;
    }

    /* ACTION BUTTONS */
    .action-link {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
        margin: 2px;
        transition: 0.2s;
    }

    .edit-btn {
        background: #e0f2fe;
        color: #0369a1;
    }

    .edit-btn:hover {
        background: #0284c7;
        color: white;
    }

    .delete-btn {
        background: #fef2f2;
        color: #dc2626;
    }

    .delete-btn:hover {
        background: #dc2626;
        color: white;
    }

    /* FOOTER / BACK BUTTON */
    .back-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 11px 20px;
        background: #0f172a;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
    }

    .back-btn:hover {
        background: #1e293b;
    }
</style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header-banner">
        <h2>🐶 My Pets</h2>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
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

                        <td>
                            <strong>
                                #<?php echo htmlspecialchars($row['id']); ?>
                            </strong>
                        </td>

                        <td>
                            <img
                                src="uploads/<?php echo htmlspecialchars($row['photo']); ?>"
                                class="pet-img"
                                alt="Pet Photo"
                                onerror="this.style.display='none';"
                            >
                        </td>

                        <td>
                            <strong>
                                <?php echo htmlspecialchars($row['pet_name']); ?>
                            </strong>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['breed']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['age']); ?> yrs
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['gender']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['owner_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['vaccination_date']); ?>
                        </td>

                        <td>

                            <a
                                href="edit_pet.php?id=<?php echo $row['id']; ?>"
                                class="action-link edit-btn"
                            >
                                Edit
                            </a>

                            <a
                                href="delete_pet.php?id=<?php echo $row['id']; ?>"
                                class="action-link delete-btn"
                                onclick="return confirm('Are you sure you want to delete this pet?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

            <?php
                }
            }
            else
            {
                echo "<tr>
                        <td colspan='9' style='padding:30px; color:#64748b;'>
                            No pets found for your account.
                        </td>
                      </tr>";
            }
            ?>

            </tbody>
        </table>
    </div>

    <!-- BACK BUTTON -->

    <a href="pet_menu.php" class="back-btn">
        ← Back to Pet Menu
    </a>

</div>

</body>
</html>

