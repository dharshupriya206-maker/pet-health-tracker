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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors - Pet Care</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #fdf2f8; color: #4a044e; padding: 30px 0; min-height: 100vh; }
        .container { width: 92%; max-width: 1100px; margin: 0 auto; }

        .header { background: white; padding: 20px 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(131, 24, 67, 0.05); border-left: 5px solid #ec4899; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { color: #831843; font-size: 24px; }
        .header p { color: #9d174d; margin-top: 4px; font-size: 14px; }

        .btn { display: inline-block; padding: 10px 18px; background: #db2777; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 14px; transition: 0.3s; }
        .btn:hover { background: #be185d; }

        .doctors { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 22px; }
        .doctor-card { background: white; padding: 25px; border-radius: 14px; box-shadow: 0 4px 12px rgba(131, 24, 67, 0.08); border-top: 4px solid #ec4899; transition: 0.3s; }
        .doctor-card:hover { transform: translateY(-4px); box-shadow: 0 6px 18px rgba(131, 24, 67, 0.15); }

        .doctor-top { display: flex; align-items: center; margin-bottom: 18px; }
        .doctor-icon { width: 60px; height: 60px; background: #fbcfe8; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; margin-right: 15px; }
        .doctor-name h3 { color: #831843; font-size: 18px; }
        .doctor-name p { color: #be185d; font-size: 13px; font-weight: bold; }

        .details { line-height: 2; color: #4a044e; font-size: 14px; }
        .details strong { color: #831843; }
        .buttons { margin-top: 18px; display: flex; gap: 10px; }

        .action-btn { padding: 8px 14px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: bold; }
        .edit { background: #fbcfe8; color: #831843; }
        .edit:hover { background: #f472b6; color: white; }
        .delete { background: #fef2f2; color: #ef4444; border: 1px solid #fecaca; }
        .delete:hover { background: #ef4444; color: white; }

        .no-doctors { background: white; padding: 40px; text-align: center; border-radius: 12px; color: #9d174d; font-weight: bold; }
        .back-container { margin-top: 25px; }
        
        @media(max-width: 800px) { .header { flex-direction: column; align-items: flex-start; gap: 12px; } }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h2>👨‍⚕️ Doctors Directory</h2>
            <p>Find and book appointments with specialized veterinary doctors</p>
        </div>
        <?php if($isAdmin): ?><a href="add_doctor.php" class="btn">+ Add Doctor</a><?php endif; ?>
    </div>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM doctors");
    if($result && mysqli_num_rows($result) > 0):
    ?>
    <div class="doctors">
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
                        <a class="action-btn edit" href="edit_doctor.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a class="action-btn delete" href="delete_doctor.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this doctor?');">Delete</a>
                    <?php else: ?>
                        <a class="btn" href="appointment.php?doctor_id=<?php echo $row['id']; ?>">📅 Book Appointment</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
        <div class="no-doctors">👨‍⚕️ No Doctors Found</div>
    <?php endif; ?>

    <div class="back-container">
        <a href="doctor_menu.php" class="btn">← Back to Doctor Menu</a>
    </div>
</div>

</body>
</html>