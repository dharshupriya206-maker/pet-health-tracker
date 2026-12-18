<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pet Health Tracker</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    font-family:Arial, sans-serif;
    color:#333;
    background:white;
}

/* ================= NAVBAR ================= */

.navbar{
    background:#ff914d;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    position:sticky;
    top:0;
    z-index:1000;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
}

.logo{
    font-size:27px;
    font-weight:bold;
}

.nav-links{
    display:flex;
    align-items:center;
    gap:10px;
}

.navbar a{
    text-decoration:none;
    color:white;
}

.btn{
    padding:10px 20px;
    border-radius:25px;
    color:white;
    background:#222;
    transition:.3s;
}

.btn:hover{
    background:white;
    color:#222;
    transform:translateY(-2px);
}

/* ================= HERO ================= */

.hero{
    min-height:88vh;

    background:
    linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
    url('images/dog.jpeg');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    text-align:center;
    color:white;
    padding:40px 20px;
}

.hero-content{
    max-width:850px;
    animation:fadeUp 1s ease;
}

.hero h1{
    font-size:55px;
    margin-bottom:20px;
    line-height:1.15;
}

.hero p{
    font-size:21px;
    line-height:1.6;
    margin-bottom:30px;
}

.start-btn{
    display:inline-block;
    background:#ff914d;
    color:white;
    text-decoration:none;
    padding:14px 30px;
    border-radius:30px;
    font-weight:bold;
    transition:.3s;
}

.start-btn:hover{
    background:#ff6b00;
    transform:translateY(-4px);
    box-shadow:0 8px 20px rgba(0,0,0,.3);
}

/* ================= COMMON ================= */

.section-title{
    text-align:center;
    font-size:34px;
    color:#333;
    margin-bottom:12px;
}

.section-subtitle{
    text-align:center;
    color:#777;
    font-size:17px;
    max-width:700px;
    margin:0 auto;
    line-height:1.6;
}

/* ================= FEATURES ================= */

.features{
    padding:80px 7%;
    background:#fff;
}

.cards{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
    margin-top:45px;
}

.card{
    background:white;
    padding:30px 25px;
    border-radius:18px;

    box-shadow:0 5px 20px rgba(0,0,0,.10);

    text-align:center;

    transition:.4s;

    border-top:4px solid #ff914d;
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0 15px 30px rgba(0,0,0,.16);
}

.card-icon{
    width:70px;
    height:70px;

    background:#fff1e8;

    border-radius:50%;

    display:flex;
    justify-content:center;
    align-items:center;

    font-size:34px;

    margin:0 auto 20px;
}

.card h3{
    font-size:21px;
    margin-bottom:12px;
    color:#333;
}

.card p{
    color:#777;
    line-height:1.6;
    font-size:15px;
}

/* ================= HOW IT WORKS ================= */

.how-section{
    background:#fff7f2;
    padding:80px 7%;
}

.steps{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
    margin-top:50px;
}

.step{
    background:white;
    padding:30px 20px;
    text-align:center;
    border-radius:18px;

    box-shadow:0 5px 18px rgba(0,0,0,.08);

    position:relative;

    transition:.3s;
}

.step:hover{
    transform:translateY(-8px);
}

.step-number{
    width:50px;
    height:50px;

    border-radius:50%;

    background:#ff914d;
    color:white;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:20px;
    font-weight:bold;

    margin:0 auto 18px;
}

.step h3{
    margin-bottom:10px;
}

.step p{
    color:#777;
    font-size:14px;
    line-height:1.6;
}

/* ================= STATISTICS ================= */

.stats{
    padding:65px 7%;
    background:#fff7f2;
    background:transparent;
    color:black;
}

.stat-container{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
    text-align:center;
}

.stat h2{
    font-size:40px;
    margin-bottom:8px;
}

.stat p{
    font-size:16px;
}


.stat-container{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
    margin-top:15px;
    

}

.stat{
    text-align:center;
    padding:30px 20px;
    border-radius:18px;
    background:white;
        background:#fff7f2;

    transition:.3s;
}

.stat:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}

.stat-icon{
    font-size:40px;
    margin-bottom:15px;
}

.stat h3{
    margin-bottom:12px;
    color:#333;
}

.stat p{
    color:#777;
    line-height:1.6;
    font-size:14px;
}




/* ================= PET CARE TIPS ================= */

.tips{
    padding:80px 7%;
    background:white;
}

.tips-container{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
    margin-top:45px;
}

.tip{
    text-align:center;
    padding:30px 20px;
    border-radius:18px;
    background:#fff7f2;
    transition:.3s;
}

.tip:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}

.tip-icon{
    font-size:40px;
    margin-bottom:15px;
}

.tip h3{
    margin-bottom:12px;
    color:#333;
}

.tip p{
    color:#777;
    line-height:1.6;
    font-size:14px;
}

@media(max-width:900px){
    .tips-container{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:600px){
    .tips-container{
        grid-template-columns:1fr;
    }
}

/* ================= ABOUT ================= */

.about{
    padding:80px 10%;
    background:#f8f8f8;
    text-align:center;
}

.about-content{
    max-width:850px;
    margin:30px auto 0;
}

.about p{
    color:#666;
    line-height:1.8;
    font-size:17px;
}
/* ================= FOOTER ================= */

.footer{
    background:#222;
    color:white;
    text-align:center;
    padding:25px 15px;
}

.footer p{
    color:#bbb;
    margin-top:8px;
    font-size:14px;
}

/* ================= ANIMATION ================= */

@keyframes fadeUp{

    from{
        opacity:0;
        transform:translateY(30px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

/* ================= RESPONSIVE ================= */

@media(max-width:900px){

    .cards{
        grid-template-columns:repeat(2,1fr);
    }

    .steps{
        grid-template-columns:repeat(2,1fr);
    }

    .stat-container{
        grid-template-columns:repeat(2,1fr);
        gap:35px;
    }

    .hero h1{
        font-size:42px;
    }

}

@media(max-width:600px){

    .navbar{
        padding:15px 20px;
    }

    .logo{
        font-size:20px;
    }

    .cards{
        grid-template-columns:1fr;
    }

    .steps{
        grid-template-columns:1fr;
    }

    .stat-container{
        grid-template-columns:1fr 1fr;
    }

    .hero{
        min-height:80vh;
    }

    .hero h1{
        font-size:34px;
    }

    .hero p{
        font-size:17px;
    }

    .section-title{
        font-size:28px;
    }

    .nav-links .btn{
        padding:8px 12px;
        font-size:13px;
    }

}

</style>

</head>

<body>


<!-- ================= NAVBAR ================= -->

<div class="navbar">

    <div class="logo">
        🐶 Pet Health Tracker
    </div>

    <div class="nav-links">

        <a href="login.php" class="btn">
            Login
        </a>

        <a href="register.php" class="btn">
            Register
        </a>

    </div>

</div>


<!-- ================= HERO ================= -->

<section class="hero">

    <div class="hero-content">

        <h1>
            Keep Your Pet<br>
            Healthy & Happy 🐾
        </h1>

        <p>
            Track vaccinations, medical records,
            appointments and your pet's health
            in one simple place.
        </p>

        <a href="register.php" class="start-btn">
            Get Started →
        </a>

    </div>

</section>


<!-- ================= FEATURES ================= -->

<section class="features">

    <h2 class="section-title">
        Our Features
    </h2>

    <p class="section-subtitle">
        Everything you need to manage your pet's
        health, records and veterinary care easily.
    </p>


    <div class="cards">


        <!-- CARD 1 -->

        <div class="card">

            <div class="card-icon">
                🐾
            </div>

            <h3>
                Pet Management
            </h3>

            <p>
                Store pet details like breed, age,
                gender, owner information and photos.
            </p>

        </div>


        <!-- CARD 2 -->

        <div class="card">

            <div class="card-icon">
                💉
            </div>

            <h3>
                Vaccination Tracker
            </h3>

            <p>
                Track vaccination dates and
                keep upcoming vaccination reminders.
            </p>

        </div>


        <!-- CARD 3 -->

        <div class="card">

            <div class="card-icon">
                📋
            </div>

            <h3>
                Health Records
            </h3>

            <p>
                Maintain your pet's medical,
                treatment and health history.
            </p>

        </div>


        <!-- CARD 4 -->

        <div class="card">

            <div class="card-icon">
                👨‍⚕️
            </div>

            <h3>
                Veterinary Doctors
            </h3>

            <p>
                View veterinary doctors and
                find suitable doctors for your pet.
            </p>

        </div>


        <!-- CARD 5 -->

        <div class="card">

            <div class="card-icon">
                📅
            </div>

            <h3>
                Appointment Booking
            </h3>

            <p>
                Book and manage veterinary
                appointments quickly and easily.
            </p>

        </div>


        <!-- CARD 6 -->

        <div class="card">

            <div class="card-icon">
                🔔
            </div>

            <h3>
                Smart Reminders
            </h3>

            <p>
                Never miss important vaccination
                and appointment dates.
            </p>

        </div>


    </div>

</section>


<!-- ================= HOW IT WORKS ================= -->

<section class="how-section">

    <h2 class="section-title">
        How It Works
    </h2>

    <p class="section-subtitle">
        Managing your pet's health is simple.
        Just follow these four steps.
    </p>


    <div class="steps">


        <div class="step">

            <div class="step-number">
                01
            </div>

            <h3>
                Add Your Pet
            </h3>

            <p>
                Create your pet profile with
                basic details and photo.
            </p>

        </div>


        <div class="step">

            <div class="step-number">
                02
            </div>

            <h3>
                Track Health
            </h3>

            <p>
                Store vaccinations and
                medical records securely.
            </p>

        </div>


        <div class="step">

            <div class="step-number">
                03
            </div>

            <h3>
                Book Doctor
            </h3>

            <p>
                Choose a veterinary doctor
                and book an appointment.
            </p>

        </div>


        <div class="step">

            <div class="step-number">
                04
            </div>

            <h3>
                Get Reminders
            </h3>

            <p>
                Stay updated about upcoming
                vaccinations and appointments.
            </p>

        </div>


    </div>

</section>


<!-- ================= STATISTICS ================= -->

<section class="stats">

    <div class="stat-container">


        <div class="stat">

            <h2>🐶</h2>

            <p>
                Pet Management
            </p>

        </div>


        <div class="stat">

            <h2>💉</h2>

            <p>
                Vaccination Tracking
            </p>

        </div>


        <div class="stat">

            <h2>👨‍⚕️</h2>

            <p>
                Veterinary Support
            </p>

        </div>


        <div class="stat">

            <h2>🔔</h2>

            <p>
                Smart Reminders
            </p>

        </div>


    </div>

</section>




<!-- ================= PET CARE TIPS ================= -->

<section class="tips">

    <h2 class="section-title">
        Simple Tips for a Healthy Pet 🐾
    </h2>

    <p class="section-subtitle">
        Small daily habits can make a big difference
        in your pet's health and happiness.
    </p>

    <div class="tips-container">

        <div class="tip">
            <div class="tip-icon">🥗</div>
            <h3>Healthy Food</h3>
            <p>
                Give your pet nutritious food and
                maintain a regular feeding schedule.
            </p>
        </div>

        <div class="tip">
            <div class="tip-icon">🏃</div>
            <h3>Regular Exercise</h3>
            <p>
                Keep your pet active with regular
                walks and playtime.
            </p>
        </div>

        <div class="tip">
            <div class="tip-icon">🩺</div>
            <h3>Regular Checkups</h3>
            <p>
                Regular veterinary checkups help
                identify health problems early.
            </p>
        </div>

        <div class="tip">
            <div class="tip-icon">💉</div>
            <h3>Vaccinations</h3>
            <p>
                Keep vaccinations up to date and
                never miss important due dates.
            </p>
        </div>

    </div>

</section>


<!-- ================= ABOUT ================= -->

<section class="about">

    <h2 class="section-title">
        Why Choose Us?
    </h2>

    <div class="about-content">

        <p>
            Pet Health Tracker helps pet owners
            manage vaccinations, medical records,
            appointments and health updates in one
            convenient place.
        </p>

        <br>

        <p>
            Our goal is to make pet healthcare
            simple, organized and easy to access,
            helping pet owners take better care of
            their beloved companions.
        </p>

    </div>

</section>
<!-- ================= FOOTER ================= -->

<div class="footer">

    <div>
        © 2026 Pet Health Tracker & Vaccination Reminder System
    </div>

    <p>
        Making pet healthcare simple, organized and accessible.
    </p>

</div>


</body>
</html>