<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: dashboard.php");
    exit();
}

include("db.php");

// Delete User Logic
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM users WHERE id = '$delete_id' AND role = 'user'");
    header("Location: view_users.php");
    exit();
}

// Search Logic
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where = "WHERE role='user'";
if (!empty($search)) {
    $where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%')";
}

$result = mysqli_query($conn, "SELECT * FROM users $where ORDER BY id DESC");
$totalUsers = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users - Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #fdf2f8; color: #4a044e; padding: 30px; }
        .container { max-width: 1000px; margin: 0 auto; }
        
        .header-box {
            display: flex; justify-content: space-between; align-items: center;
            background: white; padding: 20px 25px; border-radius: 12px;
            box-shadow: 0 4px 12px rgba(131, 24, 67, 0.05); border-left: 5px solid #ec4899; margin-bottom: 20px;
        }
        .header-box h2 { color: #831843; font-size: 22px; }
        
        .stats-bar {
            background: #831843; color: white; padding: 12px 20px; border-radius: 8px;
            display: inline-block; font-size: 14px; font-weight: bold; margin-bottom: 20px;
        }

        .table-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(131, 24, 67, 0.08); }
        .search-box { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-box input { flex: 1; padding: 9px 12px; border: 1px solid #fbcfe8; border-radius: 6px; outline: none; }
        .btn { background: #db2777; color: white; padding: 9px 16px; border: none; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 13px; cursor: pointer; }
        .btn:hover { background: #be185d; }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #831843; color: white; padding: 12px; font-size: 14px; }
        td { padding: 12px; border-bottom: 1px solid #fce7f3; text-align: center; font-size: 14px; }
        tr:hover { background: #fdf2f8; }
        
        .badge { background: #fbcfe8; color: #831843; padding: 4px 10px; border-radius: 10px; font-size: 12px; font-weight: bold; }
        .btn-del { background: #fef2f2; color: #ef4444; border: 1px solid #fecaca; padding: 5px 10px; border-radius: 5px; font-size: 12px; text-decoration: none; }
        .btn-del:hover { background: #ef4444; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-box">
        <h2>👥 View Registered Users</h2>
        <a href="admin_dashboard.php" class="btn">← Back to Dashboard</a>
    </div>

    <div class="stats-bar">Total Users: <?php echo $totalUsers; ?></div>

    <div class="table-card">
        <form method="GET" class="search-box">
            <input type="text" name="search" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn">Search</button>
            <?php if(!empty($search)): ?>
                <a href="view_users.php" class="btn" style="background:#9d174d;">Reset</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if($result && mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($row['id']); ?></td>
                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><span class="badge"><?php echo htmlspecialchars($row['role']); ?></span></td>
                        <td>
                            <a href="view_users.php?delete_id=<?php echo $row['id']; ?>" class="btn-del" onclick="return confirm('Delete this user?');">Delete</a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='5' style='color:#9d174d;'>No users found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>