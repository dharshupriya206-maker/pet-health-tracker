<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);

if (!$user) { die("User not found"); }

$photo = (!empty($user['photo']) && file_exists("uploads/" . $user['photo'])) ? "uploads/" . $user['photo'] : "images/profile.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Pet Tracker</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f6f9; color: #1e293b; padding: 40px 20px; display: flex; justify-content: center; }
        .profile-card { background: white; max-width: 800px; width: 100%; border-radius: 16px; padding: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); display: flex; gap: 30px; align-items: center; border: 1px solid #e2e8f0; }
        .profile-left { width: 220px; text-align: center; border-right: 2px solid #f1f5f9; padding-right: 25px; }
        .profile-image { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 3px solid #0F172A; }
        .profile-name { margin-top: 12px; font-size: 20px; font-weight: bold; color: #0F172A; }
        .profile-role { color: #64748b; font-size: 13px; margin-top: 4px; }
        .profile-right { flex: 1; }
        .profile-heading { font-size: 22px; color: #0F172A; margin-bottom: 16px; font-weight: bold; }
        .profile-info { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .info-box { background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .info-label { font-size: 11px; color: #64748b; font-weight: 600; }
        .info-value { font-size: 14px; font-weight: bold; margin-top: 2px; }
        .buttons { margin-top: 20px; display: flex; gap: 10px; }
        .btn { padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 13px; transition: 0.3s; }
        .edit-btn { background: #0F172A; color: white; }
        .back-btn { background: #e2e8f0; color: #334155; }
        @media(max-width: 650px) {
            .profile-card { flex-direction: column; }
            .profile-left { border-right: none; border-bottom: 2px solid #f1f5f9; padding-right: 0; padding-bottom: 20px; width: 100%; }
            .profile-info { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="profile-card">
    <div class="profile-left">
        <img src="<?php echo htmlspecialchars($photo); ?>" class="profile-image" alt="Profile">
        <div class="profile-name"><?php echo htmlspecialchars($user['name']); ?></div>
        <div class="profile-role">🐾 Pet Tracker User</div>
    </div>

    <div class="profile-right">
        <div class="profile-heading">Personal Details</div>
        <div class="profile-info">
            <div class="info-box"><div class="info-label">👤 Full Name</div><div class="info-value"><?php echo htmlspecialchars($user['name']); ?></div></div>
            <div class="info-box"><div class="info-label">📧 Email</div><div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div></div>
            <div class="info-box"><div class="info-label">📱 Phone</div><div class="info-value"><?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : "Not Added"; ?></div></div>
            <div class="info-box"><div class="info-label">📍 Address</div><div class="info-value"><?php echo !empty($user['address']) ? htmlspecialchars($user['address']) : "Not Added"; ?></div></div>
            <div class="info-box"><div class="info-label">🔐 Account Type</div><div class="info-value">User</div></div>
            <div class="info-box"><div class="info-label">🟢 Status</div><div class="info-value">Active</div></div>
        </div>
        <div class="buttons">
            <a href="edit_profile.php" class="btn edit-btn">✏️ Edit Profile</a>
            <a href="dashboard.php" class="btn back-btn">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>