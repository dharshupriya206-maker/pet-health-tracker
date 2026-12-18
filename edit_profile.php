<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['update'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    /* ================= PHOTO UPLOAD ================= */

    $photo_name = null;

    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0)
    {
        $photo = $_FILES['photo'];

        $original_name = $photo['name'];
        $tmp_name = $photo['tmp_name'];

        $extension = strtolower(
            pathinfo($original_name, PATHINFO_EXTENSION)
        );

        $allowed = array("jpg","jpeg","png","gif","webp");

        if(in_array($extension, $allowed))
        {
            $photo_name = time() . "_" . uniqid() . "." . $extension;

            move_uploaded_file(
                $tmp_name,
                "uploads/" . $photo_name
            );
        }
    }

    /* ================= UPDATE USER ================= */

    if($photo_name != null)
    {
        $sql = "UPDATE users SET
                name='$name',
                email='$email',
                phone='$phone',
                address='$address',
                photo='$photo_name'
                WHERE id='$user_id'";
    }
    else
    {
        $sql = "UPDATE users SET
                name='$name',
                email='$email',
                phone='$phone',
                address='$address'
                WHERE id='$user_id'";
    }

    if(mysqli_query($conn, $sql))
    {
        header("Location: profile.php");
        exit();
    }
    else
    {
        echo "<script>alert('Profile Update Failed');</script>";
    }
}

/* ================= GET USER DETAILS ================= */

$result = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($result);


/* ================= CURRENT PHOTO ================= */

if(!empty($user['photo']))
{
    $current_photo = "uploads/" . $user['photo'];
}
else
{
    $current_photo = "images/profile.png";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Profile</title>

<style>

body{
    background:#f4f6f9;
    font-family:Arial,sans-serif;
}

.container{
    width:500px;
    max-width:90%;
    margin:40px auto;
}

.card{
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.12);
}

h2{
    text-align:center;
    color:#ff914d;
    margin-bottom:25px;
}

/* PROFILE PHOTO */

.photo-section{
    text-align:center;
    margin-bottom:25px;
}

.profile-photo{
    width:130px;
    height:130px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid #ffb98f;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.photo-section input{
    margin-top:15px;
}

/* FORM */

label{
    display:block;
    font-weight:bold;
    color:#555;
    margin-top:10px;
}

input,
textarea{
    width:100%;
    padding:11px;
    margin-top:8px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
    box-sizing:border-box;
}

textarea{
    height:90px;
    resize:none;
}

input:focus,
textarea:focus{
    outline:none;
    border-color:#ff914d;
}

/* BUTTONS */

button{
    background:#ff914d;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#ff6b00;
}

a{
    text-decoration:none;
    background:#555;
    color:white;
    padding:12px 20px;
    border-radius:8px;
    margin-left:10px;
}

a:hover{
    background:#333;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h2>✏️ Edit Profile</h2>


<!-- ================= PHOTO ================= -->

<div class="photo-section">

    <img src="<?php echo $current_photo; ?>"
         class="profile-photo">

    <br>

    <label>Change Profile Photo</label>

    <input type="file"
           name="photo"
           accept="image/*"
           form="profileForm">

</div>


<!-- ================= FORM ================= -->

<form method="POST"
      enctype="multipart/form-data"
      id="profileForm">

    <label>Name</label>

    <input type="text"
           name="name"
           value="<?php echo htmlspecialchars($user['name']); ?>"
           required>


    <label>Email</label>

    <input type="email"
           name="email"
           value="<?php echo htmlspecialchars($user['email']); ?>"
           required>


    <label>Phone</label>

    <input type="text"
           name="phone"
           value="<?php echo htmlspecialchars($user['phone']); ?>">


    <label>Address</label>

    <textarea name="address"><?php echo htmlspecialchars($user['address']); ?></textarea>


    <button type="submit" name="update">
        💾 Update Profile
    </button>

    <a href="profile.php">
        Cancel
    </a>

</form>

</div>

</div>

</body>

</html>


