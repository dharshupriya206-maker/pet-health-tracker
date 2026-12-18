<?php
session_start();
include("db.php");

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'];

$totalPets = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pets");
if($result){
    $row = mysqli_fetch_assoc($result);
    $totalPets = $row['total'];
}
?> 

  
<!DOCTYPE html> 
 <html lang="en">  
<head>  

<link rel="stylesheet" href="css/style.css">
<meta charset="UTF-8">  
<meta name="viewport" content="width=device-width, initial-scale=1.0">  
<title>Pet Health Tracker Dashboard</title>

  <style>  
  
*{  
margin:0;  
padding:0;  
box-sizing:border-box;  
font-family:Arial,sans-serif;  
}  
  
body{  
display:flex;  
background:#f4f6f9;  
  
}  
  
/* Sidebar */  
  
.sidebar{  
width:250px;  
height:100vh;  
background:linear-gradient(180deg,#ff914d,#ff6b00);  
color:white;  
position:fixed;  

left:0;  
top:0;  
padding:20px;  
}  
  
.logo{  
font-size:28px;  
font-weight:bold;  
text-align:center;  
margin-bottom:30px;  
}  
  
.logo i{  
font-size:40px;  
margin-bottom:10px;  
display:block;  
}  
  
.sidebar ul{  
list-style:none;  
}  
  
.sidebar ul li{  
margin:15px 0;  
}  
  
.sidebar ul li a{  
color:white;  
text-decoration:none;  
display:block;  

padding:12px;  
border-radius:8px;  
transition:.3s;  
}  
  
.sidebar ul li a:hover{  
background:rgba(255,255,255,.2);  
}  
  
.sidebar ul li a i{  
margin-right:10px;  
}  
  
/* Main */  
  
.main{  
margin-left:250px;  
width:100%;  
padding:25px;  
}  
  
.topbar{  
display:flex;  
justify-content:space-between;  
align-items:center;  
margin-bottom:20px;  
}  
  
.topbar h2{  
color:#333;  
}  
  
.user{  
font-size:18px;  
font-weight:bold;  
color:#444;  
}  
/* Welcome Banner */  
  
.banner{  
    background:linear-gradient(90deg,#ff914d,#ffb36b);  
    color:white;  
    padding:25px;  
    border-radius:15px;  
    display:flex;  
    justify-content:space-between;  
    align-items:center;  
    margin-bottom:30px;  
}  
  
.banner h1{  
    font-size:30px;  
    margin-bottom:10px;  
}  
  
.banner p{  
    font-size:16px;  
}  
  
.banner img{  
    width:180px;  
}  
  
/* Dashboard Cards */  
  
.cards{  
    display:grid;  
    grid-template-columns:repeat(4,1fr);  
    gap:20px;  
    margin-bottom:30px;  
}  
  
.card{  
    background:white;  
    border-radius:15px;  
    padding:20px;  
    box-shadow:0 5px 12px rgba(0,0,0,.1);  
    transition:.3s;  
}  
  
.card:hover{  
    transform:translateY(-5px);  
}  
  
.card i{  
    font-size:35px;  
    color:#ff914d;  
    margin-bottom:15px;  
}  
  
.card h3{  
    color:#555;  
    margin-bottom:10px;  
}  
  
.card h2{  
    color:#222;  
}  
  
/* Table Section */  
  
.tables{  
    display:grid;  
    grid-template-columns:1fr 1fr;  
    gap:20px;  
}  
  
.table-box{  
    background:white;  
    padding:20px;  
    border-radius:15px;  
    box-shadow:0 5px 10px rgba(0,0,0,.1);  
}  
  
.table-box h3{  
    margin-bottom:15px;  
    color:#333;  
}  
  
table{  
    width:100%;  
    border-collapse:collapse;  
}  
  
table th{  
    background:#ff914d;  
    color:white;  
    padding:12px;  
}  
  
table td{  
    padding:12px;  
    border-bottom:1px solid #ddd;  
    text-align:center;  
}  
  
</style>  
</head> 
 <body> 
     <!-- Sidebar -->
        <div class="sidebar"> 
             <div class="logo">  
Pet Tracker  
</div> 
 <ul>  
    <li><a href="dashboard.php"> Dashboard</a></li> 
     <li><a href="pet_menu.php">Pets</a></li>
       <li><a href="view_doctor.php" class="btn btn-info">View Doctors</a></li> 
        <li><a href="appointment_menu.php">Appointment</a></li>  
        <li><a href="vaccination.php">Vaccination</a></li>
          <li><a href="logout.php">Logout</a></li>  </ul>
          </div>
            <div class="main">
                  <div class="topbar">  
                    <h2>Dashboard</h2>
                      <div class="user">  
Welcome, <?php echo $name; ?>  
</div>  
</div>
  <div class="banner">  
    <div>  
        <h1>Hello</h1> 
         <p>Manage your pets and vaccination records easily.</p> 
         </div> 
          <img src="images/dog.png" alt="Dog">
          </div>  
<!-- Statistics Cards -->  
 <div class="cards"> 
     <div class="card">  
  
    <h3>Total Pets</h3>  
    <h2>0</h2>  
</div>  

<div class="card">  
    <h3>Vaccinations</h3>  
    <h2>0</h2>  
</div>  

<div class="card">  
    <h3>Health Records</h3>  
    <h2>0</h2>  
</div>  

<div class="card">  
    <h3>Appointments</h3>  
    <h2>0</h2>  
</div>

</div>
  <!-- Tables -->
     <div class="tables">  
        <!-- Recent Pets -->  

<div class="table-box">  

    <h3>Recent Pets</h3>  

    <table>  

        <tr>  
            <th>Pet Name</th>  
            <th>Type</th>  
            <th>Age</th>  
        </tr>  

        <tr>  
            <td>Tommy</td>  
            <td>Dog</td>  
            <td>2 Years</td>  
        </tr>  

        <tr>  
            <td>Luna</td>  
            <td>Cat</td>  
            <td>1 Year</td>  
        </tr>  

        <tr>  
            <td>Rocky</td>  
            <td>Dog</td>  
            <td>3 Years</td>  
        </tr>  

    </table>  

</div>  

<!-- Vaccination -->  

<div class="table-box">  

    <h3>Upcoming Vaccinations</h3>  

    <table>  

        <tr>  
            <th>Pet</th>  
            <th>Vaccine</th>  
            <th>Date</th>  
        </tr>  

        <tr>  
            <td>Sai</td>  
            <td>Rabies</td>  
            <td>20-07-2026</td>  
        </tr>  

        <tr>  
            <td>Bronie</td>  
            <td>DHPP</td>  
            <td>25-07-2026</td>  
        </tr>  

        <tr>  
            <td>Simba</td>  
            <td>Parvo</td>  
            <td>30-07-2026</td>  
        </tr>  

    </table>  

</div>

</div>  </div>  </body>  
</html>