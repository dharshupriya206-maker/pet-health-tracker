<?php
session_start();
include("db.php");

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        if($row['role'] == "admin")
        {
            header("Location: admin_dashboard.php");
        }
        else
        {
            header("Location: dashboard.php");
        }

        exit();
    }
    else
    {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>

<!DOCTYPE html>
  <html>  
<head>  
<meta charset="UTF-8">  
<meta name="viewport" content="width=device-width, initial-scale=1.0">  
<title>Login - Pet Health Tracker</title>  <style>  
*{  
    margin:0;  
    padding:0;  
    box-sizing:border-box;  
    font-family:Arial,sans-serif;  
}  
  
body{  
    background:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
    url('images/img3.jpg');
    background-size:cover;
    background-position:center;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:left;
    color:white;
    padding:20px;  
    
    height:100vh;  
    
}  
  
.login-box{  
    width:400px;  
    background:transparent;  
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
    
     <div class="login-box"> 
         <h2>🐶 Login</h2>  
         <form method="POST"> 
             <label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit" name="login">Login</button>

<div class="text-center">  
Don't have an account?  
<a href="register.php">Register</a>  
</div>  </form>  </div>  </body>  
</html>