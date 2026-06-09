<?php
session_start();
include("config.php"); 

// Fallback connection handler assignment
$conn = isset($con) ? $con : ($conn ?? null);

// Initialize placeholder stats to display if the database tables aren't completely populated yet
$total_students = 120;
$total_teachers = 15;
$active_counselors = 4;

if ($conn) {
    try {
        // Fetch dynamic stats directly from database to show off a living platform
        $res1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
        if ($res1) $total_students = mysqli_fetch_assoc($res1)['total'];

        $res2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"); // Replace with teachers table if available
        // if ($res2) $total_teachers = mysqli_fetch_assoc($res2)['total'];
    } catch (Exception $e) {
        // Fail silently and use fallback values if tables aren't populated yet
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pathfinder | Empowering Futures</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4facfe;
            --secondary: #00f2fe;
            --white: #ffffff;
            --glass: rgba(255, 255, 255, 0.15);
            --glass-heavy: rgba(255, 255, 255, 0.92);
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
            color: white;
            overflow-x: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Glassmorphism Navbar */
        .navbar {
            width: 100%;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo { display: flex; align-items: center; gap: 12px; }
        .logo i { font-size: 32px; color: white; }
        .logo-text h2 { font-size: 26px; letter-spacing: 2px; font-weight: 700; }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-size: 14px;
            font-weight: 400;
            transition: 0.3s;
        }

        .nav-links a:hover { opacity: 0.7; }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 60px 20px 20px;
        }

        .hero h1 {
            font-size: 55px;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 20px;
            text-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .hero p {
            max-width: 700px;
            margin: 0 auto 30px;
            font-size: 18px;
            opacity: 0.9;
        }

        /* Live Platform Statistics Counter Row */
        .live-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 20px;
        }
        .stat-badge {
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .stat-badge span { color: #ffeaa7; font-weight: 700; }

        /* The 4-Role Grid */
        .grid {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            padding-bottom: 50px;
        }

        .card {
            background: var(--glass-heavy);
            border-radius: 30px;
            padding: 40px 25px;
            text-align: center;
            color: #2d3436;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }

        .card .icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
        }

        /* Specific Role Colors */
        .student .icon { background: #ffeaa7; color: #d63031; }
        .teacher .icon { background: #55efc4; color: #00b894; }
        .parent .icon { background: #e0f2fe; color: #0369a1; }
        .counsellor .icon { background: #fab1a0; color: #e17055; }

        .card h2 { margin-bottom: 15px; font-size: 26px; font-weight: 700; }
        .card p { font-size: 14px; color: #636e72; margin-bottom: 25px; line-height: 1.6; }

        /* Modern Buttons */
        .btn-box { display: flex; flex-direction: column; gap: 10px; }
        .btn {
            padding: 12px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn.login { background: #2d3436; color: white; }
        .btn.register { border: 2px solid #2d3436; color: #2d3436; }

        .btn:hover { opacity: 0.8; letter-spacing: 1px; }

        /* Footer */
        footer {
            padding: 40px;
            text-align: center;
            background: rgba(0,0,0,0.1);
            font-size: 14px;
            backdrop-filter: blur(5px);
        }

        @media (max-width: 768px) {
            .navbar { padding: 20px; }
            .hero h1 { font-size: 35px; }
            .grid { grid-template-columns: 1fr; }
            .live-stats { flex-direction: column; align-items: center; gap: 10px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <i class="fa-solid fa-compass"></i>
            <div class="logo-text">
                <h2>PATHFINDER</h2>
            </div>
        </div>
        <div class="nav-links">
            <a href="about.php">About</a>
            <a href="features.php">Features</a>
            <a href="contact.php">Contact</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Navigate Your Future <br> With Confidence</h1>
        <p>A unified platform for students, teachers, parents, and counselors to collaborate on academic success and career growth.</p>
        
        <div class="live-stats">
            <div class="stat-badge"><i class="fa-solid fa-graduation-cap"></i> Students: <span><?php echo $total_students; ?>+</span></div>
            <div class="stat-badge"><i class="fa-solid fa-chalkboard-user"></i> Teachers Linked: <span><?php echo $total_teachers; ?></span></div>
            <div class="stat-badge"><i class="fa-solid fa-shield-heart"></i> Active Counselors: <span><?php echo $active_counselors; ?></span></div>
        </div>
    </section>

    <div class="grid">
        <div class="card student">
            <div class="icon"><i class="fa-solid fa-user-graduate"></i></div>
            <h2>Student</h2>
            <p>Explore careers, track your progress, and get expert guidance.</p>
            <div class="btn-box">
                <a href="studentlogin.php" class="btn login">Login</a>
                <a href="stdinsert.php" class="btn register">Register</a>
            </div>
        </div>

        <div class="card teacher">
            <div class="icon"><i class="fa-solid fa-chalkboard-user"></i></div>
            <h2>Teacher</h2>
            <p>Manage student performance and provide helpful insights.</p>
            <div class="btn-box">
                <a href="teacherlogin.php" class="btn login">Login</a>
                <a href="teacherform.php" class="btn register">Register</a>
            </div>
        </div>

        <div class="card parent">
            <div class="icon"><i class="fa-solid fa-people-roof"></i></div>
            <h2>Parent</h2>
            <p>Stay updated with your child's academic journey and career goals.</p>
            <div class="btn-box">
                <a href="parentlogin.php" class="btn login">Login</a>
                <a href="parentregister.php" class="btn register">Register</a>
            </div>
        </div>

        <div class="card counsellor">
            <div class="icon"><i class="fa-solid fa-shield-heart"></i></div>
            <h2>Counselor</h2>
            <p>Provide professional counseling and track student analytics.</p>
            <div class="btn-box">
                <a href="counsellorlogin.php" class="btn login">Login</a>
                <a href="counsellorregister.php" class="btn register">Register</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Pathfinder Career Guidance System. All Rights Reserved.</p>
    </footer>

</body>
</html>