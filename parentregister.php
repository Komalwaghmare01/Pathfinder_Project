<?php
include("config.php");

$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = md5($_POST['password']); // Keep consistent with login md5 handling

    // Fix connection variable name to match config ($con)
    $qry = mysqli_query($con, "INSERT INTO parent (parent_name, parent_email, parent_pass) VALUES ('$name', '$email', '$password')");

    if($qry)
    {
        $success = "Registration Successful! You can login now.";
    }
    else
    {
        $error = "Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Parent Register</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
    body { min-height:100vh; display:flex; justify-content:center; align-items:center; background:linear-gradient(135deg,#1e293b,#0f172a); }
    .container { width:420px; background:white; padding:40px; border-radius:25px; box-shadow:0 20px 40px rgba(0,0,0,0.2); }
    .container h2 { text-align:center; margin-bottom:10px; color:#0f172a; }
    .container p { text-align:center; color:#64748b; margin-bottom:25px; }
    .input-box { margin-bottom:18px; }
    .input-box input { width:100%; padding:14px; border-radius:12px; border:2px solid #e2e8f0; outline:none; }
    .input-box input:focus { border-color:#2563eb; }
    .register-btn { width:100%; padding:14px; border:none; border-radius:12px; background:#2563eb; color:white; font-size:16px; font-weight:600; cursor:pointer; }
    .success { background:#dcfce7; color:#166534; padding:12px; border-radius:10px; margin-bottom:18px; text-align:center; }
    .error { background:#fee2e2; color:#b91c1c; padding:12px; border-radius:10px; margin-bottom:18px; text-align:center; }
    .login-link { text-align:center; margin-top:20px; }
    .login-link a { color:#2563eb; text-decoration:none; font-weight:600; }
</style>
</head>
<body>
<div class="container">
    <h2>Parent Registration</h2>
    <p>Create Parent Account</p>

    <?php if(!empty($success)): ?>
        <div class='success'><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if(!empty($error)): ?>
        <div class='error'><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-box">
            <input type="text" name="name" placeholder="Enter Username" required>
        </div>
        <div class="input-box">
            <input type="email" name="email" placeholder="Enter Email" required>
        </div>
        <div class="input-box">
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>
        <button type="submit" class="register-btn">Register Now</button>
    </form>

    <div class="login-link">
        Already Registered? <a href="parentlogin.php">Login Here</a>
    </div>
</div>
</body>
</html>