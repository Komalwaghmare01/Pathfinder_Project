<?php
session_start();
include("config.php");

/* If already logged in, skip the login page entirely */
if(isset($_SESSION['parent_user']))
{
    header("location:parent_dashboard.php");
    exit();
}

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $myusername = mysqli_real_escape_string($con, $_POST['username']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM parent WHERE parent_name='$myusername' AND parent_pass='$password'";
    $result = mysqli_query($con, $sql);

    if(mysqli_num_rows($result) == 1)
    {
        $row = mysqli_fetch_assoc($result);
        
        // Match the session key used by the dashboard
        $_SESSION['parent_user'] = $myusername;
        // Automatically find real database IDs if available, default to 1 otherwise
        $_SESSION['parent_id'] = $row['id'] ?? 1; 
        $_SESSION['student_id'] = $row['student_id'] ?? 1;

        header("location:parent_dashboard.php");
        exit();
    }
    else
    {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Parent Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
    body { height:100vh; display:flex; justify-content:center; align-items:center; background:linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb); overflow:hidden; }
    .login-box { width:400px; background:rgba(255,255,255,0.95); padding:40px 35px; border-radius:25px; box-shadow:0 20px 40px rgba(0,0,0,0.3); text-align:center; }
    .login-box h2 { color:#0f172a; margin-bottom:10px; }
    .login-box p { color:#64748b; margin-bottom:25px; font-size:14px; }
    .input-box { margin-bottom:18px; }
    .input-box input { width:100%; padding:14px; border-radius:12px; border:2px solid #e2e8f0; outline:none; font-size:15px; }
    .input-box input:focus { border-color:#2563eb; box-shadow:0 0 10px rgba(37,99,235,0.2); }
    .login-btn { width:100%; padding:14px; border:none; border-radius:12px; background:linear-gradient(to right,#2563eb,#1d4ed8); color:white; font-size:16px; font-weight:600; cursor:pointer; }
    .error { background:#fee2e2; color:#b91c1c; padding:12px; border-radius:10px; margin-bottom:18px; font-size:14px; }
    .register-link { margin-top:20px; font-size:14px; }
    .register-link a { text-decoration:none; color:#2563eb; font-weight:600; }
</style>
</head>
<body>
<div class="login-box">
    <h2>Parent Login</h2>
    <p>Access your child's progress dashboard</p>

    <?php if(!empty($error)): ?>
        <div class='error'><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-box">
            <input type="text" name="username" placeholder="Enter Username" required>
        </div>
        <div class="input-box">
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>
        <button type="submit" class="login-btn">Login Now</button>
    </form>

    <div class="register-link">
        New Parent? <a href="parentregister.php">Create Account</a>
    </div>
</div>
</body>
</html>