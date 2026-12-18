<?php
include("db.php");

if(isset($_POST['register']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    /* Password Check */
    if($password != $confirm_password)
    {
        echo "<script>
        alert('Passwords do not match');
        </script>";
    }
    else
    {
        /* Email Check */
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0)
        {
            echo "<script>
            alert('Email already exists');
            </script>";
        }
        else
        {
            /* Profile Picture */
            $photo = "";

            if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0)
            {
                $file_name = $_FILES['photo']['name'];
                $file_tmp = $_FILES['photo']['tmp_name'];

                $extension = strtolower(
                    pathinfo($file_name, PATHINFO_EXTENSION)
                );

                $allowed = array("jpg", "jpeg", "png");

                if(in_array($extension, $allowed))
                {
                    $photo = time() . "_" . $file_name;

                    move_uploaded_file(
                        $file_tmp,
                        "uploads/" . $photo
                    );
                }
                else
                {
                    echo "<script>
                    alert('Only JPG, JPEG and PNG images are allowed');
                    </script>";

                    exit();
                }
            }

            /* Password Encryption */
            $password = md5($password);

            /* Insert User */
            $sql = "INSERT INTO users
                    (name, email, phone, address, photo, password, role)
                    VALUES
                    ('$name', '$email', '$phone', '$address',
                     '$photo', '$password', 'user')";

            if(mysqli_query($conn, $sql))
            {
                echo "<script>
                alert('Registration Successful');
                window.location='login.php';
                </script>";
            }
            else
            {
                echo "<script>
                alert('Registration Failed');
                </script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Register - Pet Health Tracker</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    min-height:100vh;

    background:
    linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
    url('images/img1.jpg');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    color:white;

    padding:20px;
}

.register-box{
    width:400px;

    background:rgba(0,0,0,.55);

    padding:30px;

    border-radius:10px;

    box-shadow:0 0 10px rgba(0,0,0,.2);
}

h2{
    text-align:center;

    color:#ff914d;

    margin-bottom:20px;
}

label{
    display:block;

    margin-top:10px;
    margin-bottom:5px;
}

input,
textarea{
    width:100%;

    padding:10px;

    background:transparent;

    color:white;

    border:1px solid #ccc;

    border-radius:5px;

    margin-bottom:15px;

    outline:none;
}

input:focus,
textarea:focus{
    border-color:#ff914d;
}

input::placeholder,
textarea::placeholder{
    color:#ddd;
}

textarea{
    resize:none;
}

/* Profile Picture */

.photo-label{
    margin-top:10px;
}

.photo-input{
    padding:8px;

    cursor:pointer;
}

.photo-preview{
    width:80px;
    height:80px;

    border-radius:50%;

    object-fit:cover;

    border:3px solid #ff914d;

    display:none;

    margin:5px auto 15px auto;
}

/* Show Password */

.show-password{
    display:flex;

    align-items:center;

    gap:8px;

    margin-top:-5px;

    margin-bottom:15px;
}

.show-password input{
    width:auto;

    margin:0;

    cursor:pointer;
}

.show-password label{
    margin:0;

    cursor:pointer;
}

/* Button */

button{
    width:100%;

    padding:10px;

    background:#ff914d;

    color:white;

    border:none;

    border-radius:5px;

    font-size:16px;

    cursor:pointer;
}

button:hover{
    background:#e67e22;
}

.text-center{
    text-align:center;

    margin-top:15px;
}

a{
    color:#ff914d;

    text-decoration:none;
}

a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="register-box">

<h2>🐶 Register</h2>

<form method="POST"
      enctype="multipart/form-data"
      autocomplete="off">

<label>Name</label>

<input
    type="text"
    name="name"
    placeholder="Enter your name"
    autocomplete="off"
    required
>


<label>Email</label>

<input
    type="email"
    name="email"
    placeholder="Enter your email"
    value=""
    autocomplete="off"
    required
>


<label>Phone Number</label>

<input
    type="tel"
    name="phone"
    placeholder="Enter 10-digit phone number"
    maxlength="10"
    pattern="[0-9]{10}"
    autocomplete="off"
    required
>


<label>Address</label>

<textarea
    name="address"
    placeholder="Enter your address"
    rows="3"
    autocomplete="off"
    required></textarea>


<label class="photo-label">
    Profile Picture
</label>

<input
    type="file"
    name="photo"
    class="photo-input"
    accept=".jpg,.jpeg,.png"
    onchange="previewImage(event)"
>


<img
    id="photoPreview"
    class="photo-preview"
    alt="Profile Preview"
>


<label>Password</label>

<input
    type="password"
    name="password"
    id="password"
    placeholder="Enter password"
    value=""
    autocomplete="new-password"
    required
>


<label>Confirm Password</label>

<input
    type="password"
    name="confirm_password"
    id="confirm_password"
    placeholder="Confirm password"
    value=""
    autocomplete="new-password"
    required
>


<div class="show-password">

<input
    type="checkbox"
    id="showPassword"
    onclick="togglePassword()"
>

<label for="showPassword">
    Show Password
</label>

</div>


<button type="submit" name="register">
    Register
</button>


<div class="text-center">

Already have an account?

<a href="login.php">Login</a>

</div>

</form>

</div>


<script>

/* Show Password */

function togglePassword()
{
    const password =
        document.getElementById("password");

    const confirmPassword =
        document.getElementById("confirm_password");

    const checkbox =
        document.getElementById("showPassword");

    if(checkbox.checked)
    {
        password.type = "text";

        confirmPassword.type = "text";
    }
    else
    {
        password.type = "password";

        confirmPassword.type = "password";
    }
}


/* Profile Picture Preview */

function previewImage(event)
{
    const preview =
        document.getElementById("photoPreview");

    const file =
        event.target.files[0];

    if(file)
    {
        preview.src =
            URL.createObjectURL(file);

        preview.style.display = "block";
    }
    else
    {
        preview.style.display = "none";
    }
}

</script>

</body>

</html>