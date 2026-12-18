<?php
session_start();
include("db.php");

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: loginn.php");
    exit();
}

$name = $_SESSION['name'] ?? "User";
$role = $_SESSION['role'] ?? "user";

// Total Pets
$totalPets = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pets");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalPets = $row['total'];
}

// Total Doctors
$totalDoctors = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM doctors");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalDoctors = $row['total'];
}

// Total Appointments
$totalAppointments = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalAppointments = $row['total'];
}

// Total Vaccinations
$totalVaccinations = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM vaccinations");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalVaccinations = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pet Health Tracker</title>

    <!-- Offline Bootstrap -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <!-- Offline Font Awesome -->
    <link rel="stylesheet" href="fontawesome/css/all.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff7f2;
            color: #333;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #ffffff;
            box-shadow: 3px 0 15px rgba(0,0,0,0.08);
            z-index: 1000;
            transition: 0.3s;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            background: #ff914d;
            color: white;
        }

        .sidebar-header i {
            font-size: 38px;
            margin-bottom: 8px;
        }

        .sidebar-header h3 {
            font-size: 20px;
            margin: 0;
            font-weight: bold;
        }

        .sidebar-header p {
            margin: 5px 0 0;
            font-size: 13px;
        }

        .sidebar-menu {
            padding: 20px 12px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: #555;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 10px;
            transition: 0.3s;
            font-size: 15px;
        }

        .sidebar-menu a i {
            width: 22px;
            text-align: center;
            color: #ff914d;
            font-size: 17px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #fff0e6;
            color: #ff6b1a;
        }

        .sidebar-menu a:hover i,
        .sidebar-menu a.active i {
            color: #ff6b1a;
        }

        .menu-title {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            font-weight: bold;
            padding: 12px 15px 8px;
            letter-spacing: 1px;
        }

        .logout {
            color: #e74c3c !important;
        }

        .logout i {
            color: #e74c3c !important;
        }

        /* ================= MAIN CONTENT ================= */

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            transition: 0.3s;
        }

        /* ================= TOP BAR ================= */

        .topbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .menu-btn {
            border: none;
            background: #fff0e6;
            color: #ff6b1a;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            font-size: 20px;
            cursor: pointer;
        }

        .welcome-text h4 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }

        .welcome-text span {
            color: #ff914d;
            font-weight: bold;
        }

        .profile-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #ff914d;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        /* ================= PAGE AREA ================= */

        .page-content {
            padding: 30px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h2 {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .page-title p {
            color: #777;
            margin: 0;
        }

        /* ================= STAT CARDS ================= */

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            transition: 0.3s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.10);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 13px;
            background: #fff0e6;
            color: #ff914d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .stat-card h6 {
            color: #777;
            margin-bottom: 8px;
        }

        .stat-card h3 {
            font-size: 28px;
            font-weight: bold;
            margin: 0;
            color: #333;
        }

        /* ================= MOBILE ================= */

        @media (max-width: 768px) {

            .sidebar {
                left: -250px;
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                padding: 0 15px;
            }

            .page-content {
                padding: 20px 15px;
            }

            .welcome-text h4 {
                font-size: 16px;
            }
        }

    </style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->

<div class="sidebar" id="sidebar">

    <div class="sidebar-header">
        <i class="fas fa-paw"></i>
        <h3>Pet Health Tracker</h3>
        <p>Pet Care Management</p>
    </div>

    <div class="sidebar-menu">

        <div class="menu-title">Main Menu</div>

        <a href="#dashboard" class="active">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>

        <a href="#pets">
            <i class="fas fa-dog"></i>
            <span>Pets</span>
        </a>

        <a href="#doctors">
            <i class="fas fa-user-md"></i>
            <span>Doctors</span>
        </a>

        <a href="#appointments">
            <i class="fas fa-calendar-check"></i>
            <span>Appointments</span>
        </a>

        <a href="#vaccinations">
            <i class="fas fa-syringe"></i>
            <span>Vaccinations</span>
        </a>

        <div class="menu-title">Account</div>

        <a href="#profile">
            <i class="fas fa-user"></i>
            <span>My Profile</span>
        </a>

        <a href="logout.php" class="logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>

    </div>

</div>

<!-- ================= MAIN CONTENT ================= -->

<div class="main-content">

    <!-- TOP BAR -->

    <div class="topbar">

        <button class="menu-btn" id="menuBtn">
            <i class="fas fa-bars"></i>
        </button>

        <div class="welcome-text">
            <h4>Welcome, <span><?php echo htmlspecialchars($name); ?></span> 👋</h4>
        </div>

        <div class="profile-area">
            <div class="profile-icon">
                <i class="fas fa-user"></i>
            </div>
        </div>

    </div>

    <!-- PART 2 WILL CONTINUE HERE -->
     <!-- ================= PAGE CONTENT ================= -->

<div class="page-content">

    <!-- ================= DASHBOARD ================= -->

    <section id="dashboard">

        <div class="page-title">
            <h2>Dashboard</h2>
            <p>Welcome to your Pet Health Tracker</p>
        </div>

        <!-- Statistics -->

        <div class="row g-4 mb-4">

            <!-- Total Pets -->
            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fas fa-dog"></i>
                    </div>

                    <h6>Total Pets</h6>

                    <h3>
                        <?php echo $totalPets; ?>
                    </h3>

                </div>

            </div>


            <!-- Total Doctors -->
            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fas fa-user-md"></i>
                    </div>

                    <h6>Total Doctors</h6>

                    <h3>
                        <?php echo $totalDoctors; ?>
                    </h3>

                </div>

            </div>


            <!-- Appointments -->
            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>

                    <h6>Appointments</h6>

                    <h3>
                        <?php echo $totalAppointments; ?>
                    </h3>

                </div>

            </div>


            <!-- Vaccinations -->
            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h6>Vaccinations</h6>

                    <h3>
                        <?php echo $totalVaccinations; ?>
                    </h3>

                </div>

            </div>

        </div>


        <!-- ================= QUICK ACTIONS ================= -->

        <div class="row g-4 mb-5">

            <div class="col-md-4">

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fas fa-plus"></i>
                    </div>

                    <h5>Add New Pet</h5>

                    <p class="text-muted">
                        Register a new pet in your records.
                    </p>

                    <a href="add_pet.php"
                       class="btn btn-warning text-white">
                        <i class="fas fa-plus"></i>
                        Add Pet
                    </a>

                </div>

            </div>


            <div class="col-md-4">

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fas fa-list"></i>
                    </div>

                    <h5>View Pets</h5>

                    <p class="text-muted">
                        View and manage all your pet records.
                    </p>

                    <a href="view_pets.php"
                       class="btn btn-warning text-white">
                        <i class="fas fa-list"></i>
                        View Pets
                    </a>

                </div>

            </div>


            <div class="col-md-4">

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fas fa-calendar-plus"></i>
                    </div>

                    <h5>Book Appointment</h5>

                    <p class="text-muted">
                        Schedule a veterinary appointment.
                    </p>

                    <a href="appointment.php"
                       class="btn btn-warning text-white">
                        <i class="fas fa-calendar-plus"></i>
                        Book Now
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= PETS SECTION ================= -->

    <section id="pets" class="mb-5">

        <div class="page-title">

            <h2>
                🐶 Pets Management
            </h2>

            <p>
                Manage all your pet records from one place.
            </p>

        </div>


        <!-- Pet Header Card -->

        <div class="stat-card mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>

                    <h4 class="mb-1">
                        <i class="fas fa-paw"
                           style="color:#ff914d;"></i>

                        Total Pets :
                        <span style="color:#ff914d;">
                            <?php echo $totalPets; ?>
                        </span>
                    </h4>

                    <p class="text-muted mb-0">
                        Keep track of all your registered pets.
                    </p>

                </div>


                <div>

                    <a href="add_pet.php"
                       class="btn btn-warning text-white me-2">

                        <i class="fas fa-plus"></i>
                        Add Pet

                    </a>


                    <a href="view_pets.php"
                       class="btn btn-outline-warning">

                        <i class="fas fa-list"></i>
                        View Pets

                    </a>

                </div>

            </div>

        </div>


        <!-- ================= RECENT PETS ================= -->

        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="mb-0">
                    🐕 Recent Pets
                </h4>

                <a href="view_pets.php"
                   class="text-decoration-none"
                   style="color:#ff914d;">

                    View All
                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Pet Name</th>

                            <th>Age</th>

                            <th>Gender</th>

                            <th>Owner</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    /*
                     * Recent 5 Pets
                     *
                     * pets table:
                     * id
                     * pet_name
                     * age
                     * gender
                     * owner_name
                     */

                    $recentPets = mysqli_query(
                        $conn,
                        "SELECT id, pet_name, age, gender, owner_name
                         FROM pets
                         ORDER BY id DESC
                         LIMIT 5"
                    );


                    if ($recentPets && mysqli_num_rows($recentPets) > 0) {

                        while ($pet = mysqli_fetch_assoc($recentPets)) {

                    ?>

                            <tr>

                                <td>

                                    <strong>
                                        🐾
                                        <?php
                                        echo htmlspecialchars(
                                            $pet['pet_name']
                                        );
                                        ?>
                                    </strong>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $pet['age']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $pet['gender']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $pet['owner_name']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <a href="edit_pet.php?id=<?php echo $pet['id']; ?>"
                                       class="btn btn-sm btn-outline-warning">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                </td>

                            </tr>

                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td colspan="5"
                                class="text-center text-muted py-4">

                                <i class="fas fa-dog fa-2x mb-2"></i>

                                <br>

                                No pets found.

                                <br><br>

                                <a href="add_pet.php"
                                   class="btn btn-warning text-white">

                                    <i class="fas fa-plus"></i>
                                    Add Your First Pet

                                </a>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>
    <!-- ================= DOCTORS SECTION ================= -->

    <section id="doctors" class="mb-5">

        <div class="page-title">

            <h2>
                👨‍⚕️ Doctors Management
            </h2>

            <p>
                Manage veterinary doctors and their details.
            </p>

        </div>


        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>

                    <h4 class="mb-1">
                        <i class="fas fa-user-md"
                           style="color:#ff914d;"></i>

                        Veterinary Doctors
                    </h4>

                    <p class="text-muted mb-0">
                        View and manage available doctors.
                    </p>

                </div>


                <a href="add_doctor.php"
                   class="btn btn-warning text-white">

                    <i class="fas fa-plus"></i>
                    Add Doctor

                </a>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Doctor Name</th>
                            <th>Specialization</th>
                            <th>Phone</th>
                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    $doctorResult = mysqli_query(
                        $conn,
                        "SELECT * FROM doctors
                         ORDER BY id DESC
                         LIMIT 5"
                    );


                    if ($doctorResult && mysqli_num_rows($doctorResult) > 0) {

                        while ($doctor = mysqli_fetch_assoc($doctorResult)) {

                    ?>

                            <tr>

                                <td>
                                    <i class="fas fa-user-md"
                                       style="color:#ff914d;"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $doctor['doctor_name']
                                    );
                                    ?>
                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $doctor['specialization']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $doctor['phone']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <a href="edit_doctor.php?id=<?php echo $doctor['id']; ?>"
                                       class="btn btn-sm btn-outline-warning">

                                        <i class="fas fa-edit"></i>

                                    </a>


                                    <a href="delete_doctor.php?id=<?php echo $doctor['id']; ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to delete this doctor?');">

                                        <i class="fas fa-trash"></i>

                                    </a>

                                </td>

                            </tr>

                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td colspan="4"
                                class="text-center text-muted py-4">

                                <i class="fas fa-user-md fa-2x mb-2"></i>

                                <br>

                                No doctors found.

                                <br><br>

                                <a href="add_doctor.php"
                                   class="btn btn-warning text-white">

                                    <i class="fas fa-plus"></i>
                                    Add Doctor

                                </a>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>



    <!-- ================= APPOINTMENT SECTION ================= -->

    <section id="appointments" class="mb-5">

        <div class="page-title">

            <h2>
                📅 Appointments
            </h2>

            <p>
                Manage your veterinary appointments.
            </p>

        </div>


        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>

                    <h4 class="mb-1">

                        <i class="fas fa-calendar-check"
                           style="color:#ff914d;"></i>

                        Appointment Management

                    </h4>

                    <p class="text-muted mb-0">
                        View, edit and manage appointments.
                    </p>

                </div>


                <a href="appointment.php"
                   class="btn btn-warning text-white">

                    <i class="fas fa-plus"></i>
                    Book Appointment

                </a>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Pet</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    $appointmentResult = mysqli_query(
                        $conn,
                        "SELECT *
                         FROM appointments
                         ORDER BY id DESC
                         LIMIT 5"
                    );


                    if (
                        $appointmentResult &&
                        mysqli_num_rows($appointmentResult) > 0
                    ) {

                        while (
                            $appointment =
                            mysqli_fetch_assoc($appointmentResult)
                        ) {

                    ?>

                            <tr>

                                <td>

                                    <i class="fas fa-paw"
                                       style="color:#ff914d;"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $appointment['pet_name']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $appointment['doctor_name']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $appointment['appointment_date']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $appointment['appointment_time']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <a href="edit_appointment.php?id=<?php echo $appointment['id']; ?>"
                                       class="btn btn-sm btn-outline-warning">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                </td>

                            </tr>

                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td colspan="5"
                                class="text-center text-muted py-4">

                                <i class="fas fa-calendar-times fa-2x mb-2"></i>

                                <br>

                                No appointments found.

                                <br><br>

                                <a href="appointment.php"
                                   class="btn btn-warning text-white">

                                    <i class="fas fa-calendar-plus"></i>
                                    Book Appointment

                                </a>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>



    <!-- ================= VACCINATION SECTION ================= -->

    <section id="vaccinations" class="mb-5">

        <div class="page-title">

            <h2>
                💉 Vaccination Management
            </h2>

            <p>
                Track your pets' vaccination records.
            </p>

        </div>


        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>

                    <h4 class="mb-1">

                        <i class="fas fa-syringe"
                           style="color:#ff914d;"></i>

                        Vaccination Records

                    </h4>

                    <p class="text-muted mb-0">
                        Keep vaccination details up to date.
                    </p>

                </div>


                <a href="vaccination.php"
                   class="btn btn-warning text-white">

                    <i class="fas fa-plus"></i>
                    Add Vaccination

                </a>

            </div>


            <div class="row g-4">

                <div class="col-md-6">

                    <div class="stat-card">

                        <div class="stat-icon">

                            <i class="fas fa-syringe"></i>

                        </div>

                        <h6>Total Vaccinations</h6>

                        <h3>
                            <?php echo $totalVaccinations; ?>
                        </h3>

                        <p class="text-muted mb-0">
                            Vaccination records stored
                        </p>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="stat-card">

                        <div class="stat-icon">

                            <i class="fas fa-calendar-alt"></i>

                        </div>

                        <h6>Vaccination Reminder</h6>

                        <p class="text-muted">
                            Check upcoming vaccination dates.
                        </p>

                        <a href="vaccination.php"
                           class="btn btn-outline-warning">

                            View Vaccinations

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- ================= PROFILE SECTION ================= -->

    <section id="profile" class="mb-5">

        <div class="page-title">

        <!-- ================= JAVASCRIPT ================= -->

<script>

    // ================= SIDEBAR TOGGLE =================

    const menuBtn = document.getElementById("menuBtn");
    const sidebar = document.getElementById("sidebar");

    menuBtn.addEventListener("click", function () {

        sidebar.classList.toggle("active");

    });


    // ================= SIDEBAR NAVIGATION =================

    const sidebarLinks = document.querySelectorAll(".sidebar-menu a");

    sidebarLinks.forEach(function(link) {

        link.addEventListener("click", function() {

            // Remove active class
            sidebarLinks.forEach(function(item) {

                item.classList.remove("active");

            });

            // Add active class
            this.classList.add("active");


            // Mobile sidebar close
            if (window.innerWidth <= 768) {

                sidebar.classList.remove("active");

            }

        });

    });


    // ================= SMOOTH SCROLL =================

    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {

        anchor.addEventListener("click", function(e) {

            const target = document.querySelector(
                this.getAttribute("href")
            );

            if (target) {

                e.preventDefault();

                target.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });

            }

        });

    });


    // ================= ACTIVE SECTION ON SCROLL =================

    const sections = document.querySelectorAll("section[id]");

    window.addEventListener("scroll", function() {

        let current = "";

        sections.forEach(function(section) {

            const sectionTop = section.offsetTop - 120;

            if (window.scrollY >= sectionTop) {

                current = section.getAttribute("id");

            }

        });


        sidebarLinks.forEach(function(link) {

            link.classList.remove("active");

            if (
                link.getAttribute("href") === "#" + current
            ) {

                link.classList.add("active");

            }

        });

    });


    // ================= CLOSE SIDEBAR OUTSIDE =================

    document.addEventListener("click", function(e) {

        if (
            window.innerWidth <= 768 &&
            !sidebar.contains(e.target) &&
            !menuBtn.contains(e.target)
        ) {

            sidebar.classList.remove("active");

        }

    });

</script>


<!-- ================= END ================= -->

</body>

</html>