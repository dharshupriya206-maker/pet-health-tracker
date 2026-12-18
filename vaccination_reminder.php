<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: loginn.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT v.id, p.pet_name, v.vaccine_name, v.vaccination_date, v.next_due_date, v.status
        FROM vaccinations v
        INNER JOIN pets p ON v.pet_id = p.id
        WHERE p.user_id = ?
        ORDER BY v.next_due_date ASC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vaccination Reminder</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
body { background: #f4f6f9; color: #333; padding: 30px; }
.container { max-width: 1000px; margin: auto; }
.header { background: #0f172a; color: white; padding: 20px 25px; border-radius: 10px; margin-bottom: 25px; }
.header h1 { font-size: 22px; }

/* Grid layout for separate pet containers */
.pet-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.pet-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    border-left: 5px solid #0f172a;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.pet-name {
    font-size: 18px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.pet-info {
    font-size: 14px;
    color: #334155;
    margin-bottom: 8px;
    line-height: 1.5;
}

.status {
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
    margin: 10px 0;
}

.overdue { background: #fef2f2; color: #991b1b; }
.today { background: #fee2e2; color: #dc2626; }
.soon { background: #fef3c7; color: #d97706; }
.upcoming { background: #dcfce7; color: #16a34a; }

.card-actions {
    display: flex;
    gap: 8px;
    margin-top: 15px;
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
}

.btn {
    flex: 1;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
    font-weight: 600;
    text-align: center;
    display: inline-block;
}

.btn-done { background: #dcfce7; color: #16a34a; }
.btn-wa { background: #d1fae5; color: #059669; }

.no-reminder {
    background: white;
    padding: 40px;
    text-align: center;
    border-radius: 10px;
    color: #64748b;
    grid-column: 1 / -1;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.back-btn { display: inline-block; margin-top: 25px; padding: 8px 16px; background: #0f172a; color: white; text-decoration: none; border-radius: 6px; font-size: 14px; }
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🔔 Vaccination Reminders</h1>
    </div>

    <div class="pet-grid">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $days_left = floor((strtotime($row['next_due_date']) - strtotime($today)) / 86400);
            
            if ($days_left < 0) { $text = "Overdue"; $class = "overdue"; }
            elseif ($days_left == 0) { $text = "Due Today"; $class = "today"; }
            elseif ($days_left <= 7) { $text = "Due in $days_left days"; $class = "soon"; }
            else { $text = "Upcoming"; $class = "upcoming"; }
    ?>
        <div class="pet-card">
            <div>
                <div class="pet-name">
                    <i class="fa-solid fa-paw"></i> <?php echo htmlspecialchars($row['pet_name']); ?>
                </div>
                <div class="pet-info"><strong>Vaccine:</strong> <?php echo htmlspecialchars($row['vaccine_name']); ?></div>
                <div class="pet-info"><strong>Due Date:</strong> <?php echo date('Y-m-d', strtotime($row['next_due_date'])); ?></div>
                <div><span class="status <?php echo $class; ?>"><?php echo $text; ?></span></div>
            </div>

            <div class="card-actions">
                <a href="mark_done.php?id=<?php echo $row['id']; ?>" class="btn btn-done"><i class="fa-solid fa-check"></i> Done</a>
                <a href="https://wa.me/?text=Hello,%20reminder%20for%20<?php echo urlencode($row['pet_name']); ?>'s%20vaccine%20due%20on%20<?php echo $row['next_due_date']; ?>" target="_blank" class="btn btn-wa"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
            </div>
        </div>
    <?php
        }
    } else {
    ?>
        <div class="no-reminder">
            <i class="fa-solid fa-shield-cat" style="font-size: 35px; margin-bottom: 10px; color: #0f172a;"></i>
            <p>No vaccination records found for your pets.</p>
        </div>
    <?php
    }
    ?>
    </div>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>