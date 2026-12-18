<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }
include("db.php");
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctors - Pet Health Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background: #e2e8f0; color: #0f172a; min-height: 100vh; padding: 30px 20px; }
        .container { max-width: 950px; margin: 0 auto; }
        
        .header { background: #0f172a; color: white; padding: 22px 28px; border-radius: 14px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { font-size: 22px; font-weight: 700; }
        .header p { color: #94a3b8; font-size: 13px; margin-top: 4px; }
        .add-btn { background: #6366f1; color: white; padding: 10px 18px; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: 600; }
        .add-btn:hover { background: #4f46e5; }

        .doctors-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 20px; }
        .doctor-card { background: white; border-radius: 14px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #cbd5e1; transition: 0.2s; }
        .doctor-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        
        .doctor-top { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px; }
        .doctor-icon { width: 50px; height: 50px; background: #eeefbe; border-radius: 50%; display: grid; place-items: center; font-size: 24px; }
        .doctor-name h3 { font-size: 18px; color: #0f172a; }
        .doctor-name p { color: #64748b; font-size: 13px; }

        .details { display: grid; gap: 8px; font-size: 13px; color: #475569; margin-bottom: 18px; }
        .details strong { color: #0f172a; }

        .buttons { display: flex; gap: 10px; }
        .btn { padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; text-align: center; border: none; }
        .book-btn { background: #0f172a; color: white; width: 100%; }
        .edit { background: #f59e0b; color: white; flex: 1; }
        .delete { background: #ef4444; color: white; flex: 1; }

        .no-doctors { background: white; padding: 40px; text-align: center; border-radius: 14px; color: #64748b; font-weight: 500; }
        .back-btn { display: inline-block; margin-top: 24px; background: #0f172a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h2>👨‍⚕️ Veterinary Doctors</h2>
            <p>Find and book appointments with experts</p>
        </div>
        <?php if($isAdmin): ?>
            <a href="add_doctor.php" class="add-btn">+ Add Doctor</a>
        <?php endif; ?>
    </div>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM doctors");
    if($result && mysqli_num_rows($result) > 0):
    ?>
    <div class="doctors-grid">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="doctor-card">
            <div class="doctor-top">
                <div class="doctor-icon">👨‍⚕️</div>
                <div class="doctor-name">
                    <h3><?php echo htmlspecialchars($row['doctor_name']); ?></h3>
                    <p>Veterinary Doctor</p>
                </div>
            </div>
            <div class="details">
                <div>🩺 <strong>Specialization:</strong> <?php echo htmlspecialchars($row['specialization']); ?></div>
                <div>📞 <strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></div>
                <div>📍 <strong>Address:</strong> <?php echo htmlspecialchars($row['address']); ?></div>
                <div>🏥 <strong>Clinic:</strong> Pet Care Clinic</div>
                <div>🕐 <strong>Available:</strong> 9:00 AM - 5:00 PM</div>
            </div>
            <div class="buttons">
                <?php if($isAdmin): ?>
                    <a class="btn edit" href="edit_doctor.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a class="btn delete" href="delete_doctor.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this doctor?');">Delete</a>
                <?php else: ?>
                    <a class="btn book-btn" href="appointment.php?doctor_id=<?php echo $row['id']; ?>">📅 Book Appointment</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
        <div class="no-doctors">👨‍⚕️ No Doctors Found</div>
    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>