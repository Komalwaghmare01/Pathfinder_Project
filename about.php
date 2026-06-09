<?php
session_start();
include("config.php"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Pathfinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .navbar {
            width: 100%; padding: 20px 60px; display: flex; justify-content: space-between; align-items: center;
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        .logo { display: flex; align-items: center; gap: 12px; }
        .logo i { font-size: 32px; color: white; }
        .logo-text h2 { font-size: 26px; letter-spacing: 2px; font-weight: 700; }
        .nav-links a { color: white; text-decoration: none; margin-left: 25px; font-size: 14px; transition: 0.3s; }
        .nav-links a:hover { opacity: 0.7; }
        
        .container {
            width: 90%; max-width: 900px; margin: 40px auto;
            background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 30px; padding: 50px 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); text-align: center;
        }
        .container h1 { font-size: 38px; font-weight: 700; margin-bottom: 25px; text-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .container p { font-size: 16px; line-height: 1.9; opacity: 0.95; margin-bottom: 25px; }
        .back-btn {
            display: inline-block; margin-top: 15px; padding: 12px 30px; background: #2d3436;
            color: white; text-decoration: none; border-radius: 12px; font-weight: 600; font-size: 14px; transition: 0.3s;
        }
        .back-btn:hover { opacity: 0.8; letter-spacing: 1px; }
        footer { padding: 30px; text-align: center; background: rgba(0,0,0,0.1); font-size: 14px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fa-solid fa-compass"></i>
            <div class="logo-text"><h2>PATHFINDER</h2></div>
        </div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php" style="font-weight:700;">About</a>
            <a href="features.php">Features</a>
            <a href="contact.php">Contact</a>
        </div>
    </nav>

    <div class="container">
        <h1>Shaping Futures Beyond The Classroom</h1>
        <p>Pathfinder is an all-in-one guidance ecosystem engineered to bridge the gap between academic learning and early career planning. By bringing students, educators, guardians, and professional guidance counselors together onto a singular communicative workflow, we enable accurate potential evaluation and smoother occupational roadmaps.</p>
        <p>Our goal is to ensure no student has to guess their direction. From evaluating innate performance metrics to mapping customized psychological and professional benchmarks, Pathfinder turns daunting future choices into a structured, supported, and strategic journey.</p>
        <a href="index.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Return Home</a>
    </div>

    <footer>
        <p>&copy; 2026 Pathfinder Career Guidance System. All Rights Reserved.</p>
    </footer>
</body>
</html>