<?php
session_start();
include("config.php");

// Optional login check
// if(!isset($_SESSION['login_user']))
// {
//     header("location:studentlogin.php");
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Discovery - Pathfinder</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f4f7fb;
        }

        .header{
            background:#2c3e50;
            color:white;
            padding:20px;
            text-align:center;
        }

        .header h1{
            font-size:32px;
        }

        .container{
            width:90%;
            max-width:1200px;
            margin:30px auto;
        }

        .intro{
            background:white;
            padding:25px;
            border-radius:10px;
            margin-bottom:30px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        .intro h2{
            color:#2c3e50;
            margin-bottom:15px;
        }

        .intro p{
            line-height:1.8;
            color:#555;
        }

        .career-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
        }

        .career-card{
            background:white;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .career-card:hover{
            transform:translateY(-5px);
        }

        .career-card img{
            width:100%;
            height:180px;
            object-fit:cover;
        }

        .career-content{
            padding:20px;
        }

        .career-content h3{
            color:#2c3e50;
            margin-bottom:10px;
        }

        .career-content p{
            color:#666;
            font-size:14px;
            line-height:1.6;
            margin-bottom:15px;
        }

        .btn{
            display:inline-block;
            padding:10px 18px;
            background:#3498db;
            color:white;
            text-decoration:none;
            border-radius:6px;
            transition:0.3s;
        }

        .btn:hover{
            background:#2980b9;
        }

        .section-title{
            text-align:center;
            margin-bottom:25px;
            color:#2c3e50;
            font-size:28px;
        }

        .footer{
            background:#2c3e50;
            color:white;
            text-align:center;
            padding:15px;
            margin-top:40px;
        }

        @media(max-width:768px){
            .header h1{
                font-size:24px;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Career Discovery Portal</h1>
        <p>Explore Career Opportunities for 8th to 12th Students</p>
    </div>

    <div class="container">

        <div class="intro">
            <h2>Welcome Students!</h2>
            <p>
                Choosing the right career is one of the most important decisions in life.
                This Career Discovery Portal helps students from 8th to 12th standard
                explore different career paths based on their interests, skills, and future goals.
                Discover careers in Engineering, Medical, Government Jobs, Arts, Commerce,
                Sports, Technology, and many more.
            </p>
        </div>

        <h2 class="section-title">Popular Career Options</h2>

        <div class="career-grid">

            <div class="career-card">
                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475" alt="Engineering">
                <div class="career-content">
                    <h3>Engineering</h3>
                    <p>
                        Learn about careers in Computer Science, Mechanical,
                        Civil, Electrical, Artificial Intelligence, and more.
                    </p>
                    <a href="#" class="btn">Explore</a>
                </div>
            </div>

            <div class="career-card">
                <img src="https://images.unsplash.com/photo-1584515933487-779824d29309" alt="Medical">
                <div class="career-content">
                    <h3>Medical</h3>
                    <p>
                        Explore careers like Doctor, Nurse, Pharmacist,
                        Physiotherapist, Dentist, and Healthcare Specialist.
                    </p>
                    <a href="#" class="btn">Explore</a>
                </div>
            </div>

            <div class="career-card">
                <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216" alt="Business">
                <div class="career-content">
                    <h3>Commerce & Business</h3>
                    <p>
                        Discover opportunities in CA, Banking, Finance,
                        Entrepreneurship, Marketing, and Business Management.
                    </p>
                    <a href="#" class="btn">Explore</a>
                </div>
            </div>

            <div class="career-card">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3" alt="Technology">
                <div class="career-content">
                    <h3>Technology & IT</h3>
                    <p>
                        Learn about careers in Web Development, Software Engineering,
                        Cyber Security, Data Science, and AI.
                    </p>
                    <a href="#" class="btn">Explore</a>
                </div>
            </div>

            <div class="career-card">
                <img src="https://images.unsplash.com/photo-1517649763962-0c623066013b" alt="Sports">
                <div class="career-content">
                    <h3>Sports</h3>
                    <p>
                        Build your future in Athletics, Cricket, Basketball,
                        Coaching, Fitness Training, and Sports Management.
                    </p>
                    <a href="#" class="btn">Explore</a>
                </div>
            </div>

            <div class="career-card">
                <img src="https://images.unsplash.com/photo-1455390582262-044cdead277a" alt="Arts">
                <div class="career-content">
                    <h3>Arts & Creativity</h3>
                    <p>
                        Explore careers in Design, Animation, Music,
                        Writing, Acting, Journalism, and Fine Arts.
                    </p>
                    <a href="#" class="btn">Explore</a>
                </div>
            </div>

        </div>

    </div>

    <div class="footer">
        <p>© 2026 Pathfinder Career Guidance System | Developed for Students</p>
    </div>

</body>
</html>