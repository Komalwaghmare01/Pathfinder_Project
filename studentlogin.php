<?php
session_start();
include("config.php");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if(isset($_SESSION['login_user'])) {
    header("location:studenthome.php");
    exit();
}

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_input = mysqli_real_escape_string($con, trim($_POST['username']));
    $password    = md5($_POST['password']); // Hashing password input to match database

    // Check both u_name and email columns
    $sql = "SELECT * FROM user WHERE (u_name='$login_input' OR email='$login_input') AND u_pass='$password'";
    $result = mysqli_query($con, $sql);

    if(mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['login_user'] = $row['u_name']; 
        header("location:studenthome.php");
        exit();
    } else {
        $error = "Invalid Username, Email, or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portal | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { height: 100vh; display: flex; justify-content: center; align-items: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .login-card { width: 380px; background: rgba(255, 255, 255, 0.95); padding: 45px 35px; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); text-align: center; }
        h2 { color: #2d3436; font-size: 28px; margin-bottom: 5px; }
        p.subtitle { color: #636e72; font-size: 14px; margin-bottom: 30px; }
        .input-group { margin-bottom: 18px; }
        input { width: 100%; padding: 14px 18px; border: 2px solid #e0e0e0; border-radius: 12px; font-size: 15px; outline: none; }
        input:focus { border-color: #667eea; }
        input[type="submit"] { background: linear-gradient(to right, #667eea, #764ba2); color: white; border: none; font-weight: 600; cursor: pointer; margin-top: 15px; }
        .error { background: #fff0f0; color: #d63031; padding: 12px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; border: 1px solid #fab1a0; }
        .register-link { margin-top: 25px; font-size: 14px; color: #636e72; }
        .register-link a { color: #667eea; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
<div class="login-card">
    <form method="POST">
        <h2>Student Login</h2>
        <p class="subtitle">Access your learning dashboard</p>
        <?php if(!empty($error)): ?>
            <div class='error'><?php echo $error; ?></div>
        <?php endif; ?>
        <div class="input-group">
            <input type="text" name="username" placeholder="Username or Email" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <input type="submit" value="LOGIN NOW">
        <div class="register-link">
            <p>New here? <a href="stdinsert.php">Create an account</a></p>
        </div>
    </form>
</div>
</body>
</html>