<?php
session_start();
include("db.php");

// =====================================================
// CHECK LOGIN
// =====================================================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


// =====================================================
// FETCH USER DETAILS
// =====================================================
$userQuery = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id = '$user_id'"
);

$userData = mysqli_fetch_assoc($userQuery);

$name = !empty($userData['name'])
    ? $userData['name']
    : ($_SESSION['name'] ?? 'User');

$profile_photo =
    (!empty($userData['photo']) &&
    file_exists("uploads/" . $userData['photo']))
    ? "uploads/" . $userData['photo']
    : "images/profile.png";


// =====================================================
// 1. DYNAMIC STATISTICS
// =====================================================

$totalPets = 0;
$totalVaccinations = 0;
$totalDoctors = 0;
$totalAppointments = 0;
/* =========================
   PET GENDER CHART
========================= */

$male_sql = "
    SELECT COUNT(*) AS total
    FROM pets
    WHERE user_id = '$user_id'
    AND gender = 'Male'
";

$female_sql = "
    SELECT COUNT(*) AS total
    FROM pets
    WHERE user_id = '$user_id'
    AND gender = 'Female'
";

$male_result = mysqli_query($conn, $male_sql);
$female_result = mysqli_query($conn, $female_sql);

$male_data = mysqli_fetch_assoc($male_result);
$female_data = mysqli_fetch_assoc($female_result);

$male_pets = $male_data['total'];
$female_pets = $female_data['total'];

$total_gender = $male_pets + $female_pets;

if($total_gender > 0){
    $male_percent = round(($male_pets / $total_gender) * 100);
    $female_percent = 100 - $male_percent;
}else{
    $male_percent = 0;
    $female_percent = 0;
}


/* =========================
   VACCINATION STATUS
========================= */

$pending_vaccine = 0;
$completed_vaccine = 0;

$vaccine_status_sql = "
    SELECT
        SUM(CASE WHEN v.status = 'Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN v.status = 'Completed' THEN 1 ELSE 0 END) AS completed
    FROM vaccinations v
    INNER JOIN pets p ON v.pet_id = p.id
    WHERE p.user_id = '$user_id'
";

$vaccine_status_result = mysqli_query($conn, $vaccine_status_sql);

if($vaccine_status_result){
    $vaccine_status_data =
        mysqli_fetch_assoc($vaccine_status_result);

    $pending_vaccine =
        $vaccine_status_data['pending'] ?? 0;

    $completed_vaccine =
        $vaccine_status_data['completed'] ?? 0;
}


/* =========================
   APPOINTMENT STATUS
========================= */

$pending_appointment = 0;
$approved_appointment = 0;
$completed_appointment = 0;
$cancelled_appointment = 0;

$appointment_status_sql = "
    SELECT
        SUM(CASE WHEN a.status = 'Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN a.status = 'Approved' THEN 1 ELSE 0 END) AS approved,
        SUM(CASE WHEN a.status = 'Completed' THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN a.status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled
    FROM appointments a
    INNER JOIN pets p ON a.pet_id = p.id
    WHERE p.user_id = '$user_id'
";

$appointment_status_result =
    mysqli_query($conn, $appointment_status_sql);

if($appointment_status_result){

    $appointment_status_data =
        mysqli_fetch_assoc($appointment_status_result);

    $pending_appointment =
        $appointment_status_data['pending'] ?? 0;

    $approved_appointment =
        $appointment_status_data['approved'] ?? 0;

    $completed_appointment =
        $appointment_status_data['completed'] ?? 0;

    $cancelled_appointment =
        $appointment_status_data['cancelled'] ?? 0;
}


// -----------------------------------------------------
// TOTAL PETS
// -----------------------------------------------------
$petCountQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM pets
     WHERE user_id = '$user_id'"
);

if ($petCountQuery && $row = mysqli_fetch_assoc($petCountQuery)) {
    $totalPets = $row['total'];
}


// -----------------------------------------------------
// TOTAL VACCINATIONS
// -----------------------------------------------------
$vaccineCountQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM vaccinations v
     INNER JOIN pets p ON v.pet_id = p.id
     WHERE p.user_id = '$user_id'"
);

if ($vaccineCountQuery && $row = mysqli_fetch_assoc($vaccineCountQuery)) {
    $totalVaccinations = $row['total'];
}


// -----------------------------------------------------
// TOTAL DOCTORS
// -----------------------------------------------------
$doctorCountQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM doctors"
);

if ($doctorCountQuery && $row = mysqli_fetch_assoc($doctorCountQuery)) {
    $totalDoctors = $row['total'];
}


// -----------------------------------------------------
// TOTAL APPOINTMENTS
// -----------------------------------------------------
$appointmentCountQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM appointments a
     INNER JOIN pets p ON a.pet_id = p.id
     WHERE p.user_id = '$user_id'"
);

if ($appointmentCountQuery && $row_app = mysqli_fetch_assoc($appointmentCountQuery)) {
    $totalAppointments = $row_app['total'];
}




// =====================================================
// 3. RECENT PETS
// =====================================================

$recentPetsQuery = mysqli_query(
    $conn,
    "SELECT *
     FROM pets
     WHERE user_id = '$user_id'
     ORDER BY id DESC
     LIMIT 3"
);


// =====================================================
// 4. UPCOMING VACCINATIONS
// =====================================================

$vaccinationsQuery = mysqli_query(
    $conn,
    "SELECT
        p.pet_name,
        v.vaccine_name,
        v.vaccination_date,
        v.next_due_date,
        v.status
     FROM vaccinations v
     INNER JOIN pets p ON v.pet_id = p.id
     WHERE p.user_id = '$user_id'
     AND v.next_due_date IS NOT NULL
     AND v.next_due_date >= CURDATE()
     ORDER BY v.next_due_date ASC
     LIMIT 3"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PetCare - Dashboard</title>

<!-- FontAwesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root {
    --bg-main: #f5f0ea;
    --card-bg: #fffbf7;
    --card-yellow: #fef3c7;
    --primary-orange: #f59e0b;
    --dark-brown: #2d1e15;
    --text-muted: #78716c;
    --border-color: #eadecd;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

body {
    background-color: var(--bg-main);
    color: var(--dark-brown);
    min-height: 100vh;
    display: flex;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: var(--card-bg);
    border-right: 1px solid var(--border-color);
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: fixed;
    height: 100vh;
    left: 0;
    top: 0;
}

.sidebar-top .logo {
    font-size: 18px;
    font-weight: 800;
    color: var(--dark-brown);
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 40px;
    padding-left: 10px;
}

.sidebar-top .logo i {
    color: var(--primary-orange);
    font-size: 22px;
}

.nav-links {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.nav-links li a {
    color: var(--text-muted);
    text-decoration: none;
    padding: 12px 16px;
    border-radius: 12px;
    transition: all 0.2s ease;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}

.nav-links li a:hover {
    color: var(--dark-brown);
    background: #fef3c7;
}

.nav-links li a.active {
    color: #fff;
    background: var(--dark-brown);
    box-shadow: 0 4px 12px rgba(45, 30, 21, 0.15);
}

.nav-links li a.active i {
    color: var(--primary-orange);
}

/* MAIN CONTENT */
.main-content {
    margin-left: 240px;
    flex: 1;
    padding: 30px 45px;
    max-width: calc(100% - 240px);
}

/* TOPBAR */
.topbar {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    margin-bottom: 25px;
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
    background: var(--card-bg);
    padding: 6px 16px 6px 6px;
    border-radius: 40px;
    border: 1px solid var(--border-color);
}

.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
}

.user-profile span {
    font-size: 13px;
    font-weight: 700;
    color: var(--dark-brown);
}

/* ANIMATED DOG HERO BANNER */
.dog-hero-banner {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border-radius: 24px;
    padding: 30px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    border: 1px solid #fcd34d;
    box-shadow: 0 10px 25px rgba(245, 158, 11, 0.1);
    position: relative;
    overflow: hidden;
}

.dog-hero-text h1 {
    font-size: 26px;
    font-weight: 800;
    color: var(--dark-brown);
    margin-bottom: 8px;
}

.dog-hero-text p {
    font-size: 14px;
    color: #78350f;
    font-weight: 500;
}

/* ANIMATED DOGS ROW */
.dogs-preview-row {
    display: flex;
    gap: 14px;
    align-items: center;
}

.dog-bubble {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #f59e0b;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    animation: floatDog 3s ease-in-out infinite;
}

.dog-bubble:nth-child(1) { animation-delay: 0s; }
.dog-bubble:nth-child(2) { animation-delay: 0.5s; }
.dog-bubble:nth-child(3) { animation-delay: 1s; }
.dog-bubble:nth-child(4) { animation-delay: 1.5s; }

@keyframes floatDog {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(-8px) rotate(2deg);
    }
}

.dog-bubble img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* DASHBOARD GRID */
.dashboard-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 24px;
    margin-bottom: 24px;
}

.left-cards-col {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.yellow-card {
    background: var(--card-yellow);
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.08);
    border: 1px solid #fde68a;
}

.yellow-card h3 {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    color: #92400e;
    margin-bottom: 8px;
}

.yellow-card h2 {
    font-size: 32px;
    font-weight: 800;
    color: var(--dark-brown);
}

.right-analytics-col {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.cream-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 20px;
    padding: 26px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
}

.card-header-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--dark-brown);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.stats-mini-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}

.mini-stat-box {
    background: #f5f0ea;
    border: 1px solid var(--border-color);
    padding: 18px;
    border-radius: 14px;
}

.mini-stat-box span {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--text-muted);
}

.mini-stat-box h4 {
    font-size: 22px;
    font-weight: 800;
    color: var(--dark-brown);
    margin-top: 4px;
}

/* CHARTS */
.chart-row-flex {
    display: flex;
    align-items: center;
    justify-content: space-around;
    gap: 20px;
}

.pie-chart {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: conic-gradient(
        var(--primary-orange) 0deg <?php echo ($male_percent * 3.6); ?>deg,
        #fde68a <?php echo ($male_percent * 3.6); ?>deg 360deg
    );
    position: relative;
    flex-shrink: 0;
}

.pie-chart::after {
    content: "";
    position: absolute;
    width: 76px;
    height: 76px;
    background: var(--card-bg);
    border-radius: 50%;
    top: 22px;
    left: 22px;
}

.chart-legend {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 130px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: var(--text-muted);
    font-weight: 600;
}

.legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.male-dot { background: var(--primary-orange); }
.female-dot { background: #fde68a; }

.legend-item strong {
    color: var(--dark-brown);
    margin-left: auto;
}

/* BAR CHART */
.bar-chart {
    display: flex;
    flex-direction: column;
    gap: 14px;
    width: 100%;
}

.bar-row {
    display: grid;
    grid-template-columns: 80px 1fr 30px;
    align-items: center;
    gap: 12px;
}

.bar-label {
    font-size: 12px;
    color: var(--text-muted);
    font-weight: 600;
}

.bar-bg {
    height: 8px;
    background: #eae2d0;
    border-radius: 4px;
    overflow: hidden;
}

.bar-fill {
    height: 100%;
    background: var(--primary-orange);
    border-radius: 4px;
}

.bar-number {
    font-size: 12px;
    font-weight: 700;
    color: var(--dark-brown);
    text-align: right;
}

/* APPOINTMENT BARS */
.app-bars {
    display: flex;
    align-items: flex-end;
    justify-content: space-around;
    height: 150px;
    padding-top: 10px;
    border-bottom: 1px solid var(--border-color);
}

.app-column {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    height: 100%;
    gap: 6px;
}

.app-bar {
    width: 30px;
    min-height: 4px;
    background: var(--dark-brown);
    border-radius: 6px 6px 0 0;
}

.app-value {
    font-size: 11px;
    font-weight: 700;
    color: var(--dark-brown);
}

.app-label {
    font-size: 11px;
    color: var(--text-muted);
    font-weight: 600;
}

/* TABLES */
.tables-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 40px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th {
    background: #f5f0ea;
    color: var(--text-muted);
    padding: 10px 12px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid var(--border-color);
    text-align: left;
}

table td {
    padding: 12px;
    border-bottom: 1px solid var(--border-color);
    font-size: 13px;
    color: var(--dark-brown);
    font-weight: 500;
    text-align: left;
}

table tr:last-child td {
    border-bottom: none;
}

.empty-msg {
    color: var(--text-muted);
    font-style: italic;
    text-align: center !important;
    padding: 24px !important;
}

@media (max-width: 1100px) {
    .dashboard-grid, .tables-grid {
        grid-template-columns: 1fr;
    }
    .dog-hero-banner {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-top">
        <div class="logo">
            <i class="fa-solid fa-paw"></i>
            <span>PetCare</span>
        </div>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a></li>
            <li><a href="profile.php"><i class="fa-solid fa-user"></i> <span>Profile</span></a></li>
            <li><a href="vaccination_reminder.php"><i class="fa-solid fa-bell"></i> <span>Reminder</span></a></li>
            <li><a href="pet_menu.php"><i class="fa-solid fa-dog"></i> <span>Pets</span></a></li>
            <li><a href="view_doctor.php"><i class="fa-solid fa-user-doctor"></i> <span>Doctors</span></a></li>
            <li><a href="appointment_menu.php"><i class="fa-solid fa-calendar-days"></i> <span>Appointments</span></a></li>
            <li><a href="view_vaccine.php"><i class="fa-solid fa-syringe"></i> <span>Vaccination</span></a></li>
        </ul>
    </div>
    <div>
        <ul class="nav-links">
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></a></li>
        </ul>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">
        <a href="profile.php" class="user-profile">
            <img src="<?php echo htmlspecialchars($profile_photo); ?>" class="user-avatar" alt="Profile" onerror="this.src='images/profile.png'">
            <span><?php echo htmlspecialchars($name); ?></span>
        </a>
    </div>

    <!-- ANIMATED DOG HERO BANNER -->
    <div class="dog-hero-banner">
        <div class="dog-hero-text">
            <h1>Welcome back, <?php echo htmlspecialchars($name); ?>! 🐾</h1>
            <p>Your pets' health records and schedules are fully synchronized.</p>
        </div>
        <div class="dogs-preview-row">
            <div class="dog-bubble" title="Golden Retriever">
                <img src="https://images.unsplash.com/photo-1552053831-71594a27632d?w=100&auto=format&fit=crop&q=60" alt="Dog">
            </div>
            <div class="dog-bubble" title="Beagle">
                <img src="https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?w=100&auto=format&fit=crop&q=60" alt="Dog">
            </div>
            <div class="dog-bubble" title="Pug">
                <img src="https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?w=100&auto=format&fit=crop&q=60" alt="Dog">
            </div>
            <div class="dog-bubble" title="Husky">
                <img src="https://images.unsplash.com/photo-1605568427561-40dd23c2acea?w=100&auto=format&fit=crop&q=60" alt="Dog">
            </div>
        </div>
    </div>

    <!-- DASHBOARD GRID -->
    <div class="dashboard-grid">
        
        <!-- LEFT COLUMN -->
        <div class="left-cards-col">
            <div class="yellow-card">
                <h3>Total Pets Registered</h3>
                <h2><?php echo $totalPets; ?></h2>
            </div>
            <div class="yellow-card" style="background: #fed7aa; border-color: #fdba74;">
                <h3 style="color: #7c2d12;">Total Vaccinations</h3>
                <h2 style="color: #431407;"><?php echo $totalVaccinations; ?></h2>
            </div>
            <div class="yellow-card" style="background: #e0f2fe; border-color: #bae6fd;">
                <h3 style="color: #0369a1;">Total Doctors</h3>
                <h2 style="color: #0c4a6e;"><?php echo $totalDoctors; ?></h2>
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="right-analytics-col">
            
            <div class="cream-card">
                <div class="card-header-title"><i class="fa-solid fa-chart-line" style="color: var(--primary-orange);"></i> Quick Overview</div>
                <div class="stats-mini-grid">
                    <div class="mini-stat-box">
                        <span>Total Appointments</span>
                        <h4><?php echo $totalAppointments; ?></h4>
                    </div>
                    <div class="mini-stat-box">
                        <span>Active Reminders</span>
                        <h4><?php echo $pending_vaccine; ?></h4>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 0;">
                
                <!-- PET GENDER -->
                <div class="cream-card" style="padding: 20px;">
                    <div class="card-header-title" style="margin-bottom: 12px; font-size: 13px;"><i class="fa-solid fa-venus-mars"></i> Pet Gender</div>
                    <div class="chart-row-flex">
                        <div class="pie-chart"></div>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <span class="legend-dot male-dot"></span> Male
                                <strong><?php echo $male_pets; ?></strong>
                            </div>
                            <div class="legend-item">
                                <span class="legend-dot female-dot"></span> Female
                                <strong><?php echo $female_pets; ?></strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- VACCINATION PROGRESS -->
                <div class="cream-card" style="padding: 20px;">
                    <div class="card-header-title" style="margin-bottom: 12px; font-size: 13px;"><i class="fa-solid fa-syringe"></i> Vaccination Status</div>
                    <div class="bar-chart">
                        <div class="bar-row">
                            <div class="bar-label">Pending</div>
                            <div class="bar-bg">
                                <div class="bar-fill" style="width: <?php echo ($pending_vaccine > 0) ? min($pending_vaccine * 20, 100) : 0; ?>%;"></div>
                            </div>
                            <div class="bar-number"><?php echo $pending_vaccine; ?></div>
                        </div>
                        <div class="bar-row">
                            <div class="bar-label">Completed</div>
                            <div class="bar-bg">
                                <div class="bar-fill" style="width: <?php echo ($completed_vaccine > 0) ? min($completed_vaccine * 20, 100) : 0; ?>%;"></div>
                            </div>
                            <div class="bar-number"><?php echo $completed_vaccine; ?></div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- APPOINTMENT BREAKDOWN -->
    <div class="cream-card" style="margin-bottom: 24px;">
        <div class="card-header-title"><i class="fa-solid fa-calendar-check" style="color: var(--primary-orange);"></i> Appointment Breakdown Status</div>
        <div class="app-bars">
            <div class="app-column">
                <div class="app-value"><?php echo $pending_appointment; ?></div>
                <div class="app-bar" style="height: <?php echo max(5, min($pending_appointment * 22, 100)); ?>px;"></div>
                <div class="app-label">Pending</div>
            </div>
            <div class="app-column">
                <div class="app-value"><?php echo $approved_appointment; ?></div>
                <div class="app-bar" style="height: <?php echo max(5, min($approved_appointment * 22, 100)); ?>px;"></div>
                <div class="app-label">Approved</div>
            </div>
            <div class="app-column">
                <div class="app-value"><?php echo $completed_appointment; ?></div>
                <div class="app-bar" style="height: <?php echo max(5, min($completed_appointment * 22, 100)); ?>px;"></div>
                <div class="app-label">Completed</div>
            </div>
            <div class="app-column">
                <div class="app-value"><?php echo $cancelled_appointment; ?></div>
                <div class="app-bar" style="height: <?php echo max(5, min($cancelled_appointment * 22, 100)); ?>px;"></div>
                <div class="app-label">Cancelled</div>
            </div>
        </div>
    </div>

    <!-- TABLES SECTION -->
    <div class="tables-grid">
        
        <!-- RECENT PETS -->
        <div class="cream-card">
            <h3>Recent Pets</h3>
            <table>
                <thead>
                    <tr>
                        <th>Pet Name</th>
                        <th>Breed</th>
                        <th>Age</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($recentPetsQuery && mysqli_num_rows($recentPetsQuery) > 0) {
                    while ($pet = mysqli_fetch_assoc($recentPetsQuery)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($pet['pet_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($pet['breed'] ?? 'N/A') . "</td>";
                        echo "<td>" . htmlspecialchars($pet['age'] ?? 'N/A') . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='empty-msg'>No pets found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <!-- UPCOMING VACCINATIONS -->
        <div class="cream-card">
            <h3>Upcoming Vaccinations</h3>
            <table>
                <thead>
                    <tr>
                        <th>Pet</th>
                        <th>Vaccine</th>
                        <th>Next Due Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($vaccinationsQuery && mysqli_num_rows($vaccinationsQuery) > 0) {
                    while ($vac = mysqli_fetch_assoc($vaccinationsQuery)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($vac['pet_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($vac['vaccine_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($vac['next_due_date']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='empty-msg'>No upcoming vaccinations.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>