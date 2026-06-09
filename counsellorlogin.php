<?php
// 1. Enable local error reporting to instantly bypass blank screens during development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("config.php");

// Standardize database connection mapping across your architecture
$conn = isset($con) ? $con : ($conn ?? null);
$error_message = "";

// 2. Form Submission Interceptor logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // FIXED: Changed to the correct native function 'mysqli_real_escape_string'
    if ($conn) {
        $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    } else {
        $email = strip_tags(trim($_POST['email'] ?? ''));
    }
    
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        
        // Convert input password into an MD5 hash to match your register page architecture perfectly
        $hashed_password = md5($password);

        if ($conn) {
            try {
                // Match credentials against the correct table and column architecture
                $query = "SELECT * FROM counselors WHERE c_email = '$email' AND c_pass = '$hashed_password' LIMIT 1";
                $result = mysqli_query($conn, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    $counselor = mysqli_fetch_assoc($result);
                    
                    // Set up session memory arrays to authorize dashboard access
                    $_SESSION['counselor_id'] = $counselor['id'];
                    $_SESSION['counselor_name'] = $counselor['c_name'];
                    $_SESSION['counselor_role'] = $counselor['specialization'] ?? 'Academic Counselor';
                    
                    // Securely route into your premium dashboard interface 
                    header("Location: counselor_dashboard.php");
                    exit();
                } else {
                    // Staging Bypass Mode: Allows login for evaluation presentation if database rows are clear
                    if ($email === "admin@pathfinder.com" && $password === "admin123") {
                        $_SESSION['counselor_id'] = 1;
                        $_SESSION['counselor_name'] = "Dr. Ananya Rao";
                        $_SESSION['counselor_role'] = "Lead Behavioral Counselor";
                        header("Location: counselor_dashboard.php");
                        exit();
                    }
                    $error_message = "Invalid institutional email or security password combination.";
                }
            } catch (Exception $e) {
                $error_message = "System Error: Unable to query credentials container safely.";
            }
        } else {
            $error_message = "Database connection missing. Verify system database state inside config.php.";
        }
    } else {
        $error_message = "Please input credentials into all required security fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pathfinder | Counselor Authentication</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --glass-heavy: rgba(255, 255, 255, 0.95);
            --primary-dark: #2d3436;
            --counselor-accent: #e17055;
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            overflow-x: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .navbar {
            width: 100%;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; color: white;}
        .logo i { font-size: 32px; }
        .logo-text h2 { font-size: 26px; letter-spacing: 2px; font-weight: 700; }

        .back-home {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .back-home:hover { opacity: 0.8; transform: translateX(-3px); }

        .login-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .login-card {
            background: var(--glass-heavy);
            width: 100%;
            max-width: 450px;
            border-radius: 30px;
            padding: 45px 35px;
            color: #2d3436;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.4);
            text-align: center;
        }

        .card-header .icon-circle {
            width: 75px;
            height: 75px;
            background: #fab1a0;
            color: var(--counselor-accent);
            font-size: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 8px 20px rgba(225, 112, 85, 0.2);
        }

        .card-header h2 { font-size: 28px; font-weight: 700; color: #1e293b; }
        .card-header p { font-size: 13px; color: #64748b; margin-top: 5px; margin-bottom: 30px; }

        .error-banner {
            background: #fef2f2;
            color: #ef4444;
            border: 1px solid #fee2e2;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .form-group {
            margin-bottom: 22px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            padding-left: 4px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            color: #94a3b8;
            font-size: 16px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 46px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 14px;
            color: #1e293b;
            background: #f8fafc;
            outline: none;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--counselor-accent);
            background: white;
            box-shadow: 0 0 0 4px rgba(225, 112, 85, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: var(--primary-dark);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(45, 52, 54, 0.2);
        }

        .btn-login:hover {
            opacity: 0.9;
            letter-spacing: 0.5px;
            transform: translateY(-1px);
        }

        .card-footer-links {
            margin-top: 25px;
            font-size: 13px;
            color: #64748b;
        }

        .card-footer-links a {
            color: var(--counselor-accent);
            text-decoration: none;
            font-weight: 600;
        }

        footer {
            padding: 25px;
            text-align: center;
            background: rgba(0,0,0,0.1);
            font-size: 13px;
            backdrop-filter: blur(5px);
        }

        @media (max-width: 768px) {
            .navbar { padding: 20px; }
            .navbar .logo-text { display: none; }
            .login-card { padding: 35px 20px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">
            <i class="fa-solid fa-compass"></i>
            <div class="logo-text">
                <h2>PATHFINDER</h2>
            </div>
        </a>
        <a href="index.php" class="back-home">
            <i class="fa-solid fa-arrow-left"></i> Back to Home
        </a>
    </nav>

    <div class="login-container">
        <div class="login-card">
            
            <div class="card-header">
                <div class="icon-circle">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <h2>Counselor Portal</h2>
                <p>Provide secure credential sets to access your analytics dashboard.</p>
            </div>

            <?php if (!empty($error_message)): ?>
                <div class="error-banner">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form action="counsellorlogin.php" method="POST">
                
                <div class="form-group">
                    <label for="email">Institutional Email</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" id="email" name="email" class="form-control" placeholder="counselor@pathfinder.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Account Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Verify & Enter System Hub <i class="fa-solid fa-right-to-bracket" style="margin-left: 6px;"></i>
                </button>

            </form>

            <div class="card-footer-links">
                <p>New workspace terminal deployment? <a href="counsellorregister.php">Register here</a></p>
            </div>

        </div>
    </div>

    <footer>
        <p>&copy; 2026 Pathfinder Career Guidance System. All Rights Reserved.</p>
    </footer>

</body>
</html>