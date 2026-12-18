<?php
include("db.php");

if(isset($_POST['register']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        echo "<script>
        alert('Passwords do not match');
        </script>";
    }
    else
    {
        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0)
        {
            echo "<script>
            alert('Email already exists');
            </script>";
        }
        else
        {
            $password = md5($password);

            $sql = "INSERT INTO users(name,email,password)
                    VALUES('$name','$email','$password')";

            if(mysqli_query($conn,$sql))
            {
                echo "<script>
                alert('Registration Successful');
                window.location='loginn.php';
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Pet Health Tracker</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:linear-gradient(to right,#ff914d,#ffb347);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.register-box{
    width:400px;
    background:#fff;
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

input{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    margin-bottom:15px;
}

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

</style>
</head>

<body>

<div class="register-box">

<h2>🐶 Register</h2>

<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<label>Confirm Password</label>
<input type="password" name="confirm_password" required>

<button type="submit" name="register">Register</button>

<div class="text-center">
Already have an account?
<a href="loginn.php">Login</a>
</div>

</form>

</div>

</body>
</html>