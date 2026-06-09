<?php
session_start();
include("config.php");

$conn = isset($con) ? $con : ($conn ?? null);

// Access Control Setup matching your user table variables
$u_id = isset($_SESSION['u_id']) ? $_SESSION['u_id'] : 1;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Explorer"; 
$school_code = isset($_SESSION['school_code']) ? $_SESSION['school_code'] : "SCH-GENERAL";

$quiz_completed = false;
$archetype = "";

// 1. Initial lookup to see if this user has already completed the assessment tracker
if ($conn) {
    $check_q = "SELECT fun_quiz_status, fun_quiz_result FROM user WHERE u_id = '$u_id'";
    $check_res = mysqli_query($conn, $check_q);
    if ($check_res && mysqli_num_rows($check_res) > 0) {
        $student_data = mysqli_fetch_assoc($check_res);
        if (($student_data['fun_quiz_status'] ?? '') == 'Completed') {
            $quiz_completed = true;
            $archetype = $student_data['fun_quiz_result'];
        }
    }
}

// 2. Process the 10-Question Weighted Form Submission Engine
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_fun_quiz'])) {
    
    // Initialize tracking arrays for streams
    $scores = ['tech' => 0, 'arts' => 0, 'science' => 0, 'biz' => 0];
    
    // Loop through all 10 responses and tally vector directions
    for ($i = 1; $i <= 10; $i++) {
        $ans = $_POST["q$i"] ?? '';
        if (array_key_exists($ans, $scores)) {
            $scores[$ans]++;
        }
    }
    
    // Calculate the dominant archetype mapping profile direction
    $max_score = max($scores);
    $dominant_stream = array_search($max_score, $scores);
    
    switch ($dominant_stream) {
        case 'tech':
            $archetype = "The Digital Architect 🚀 (AI, Software Engineering & Robotics)";
            break;
        case 'arts':
            $archetype = "The Maverick Creator 🎨 (UI/UX Design, Media & Digital Arts)";
            break;
        case 'science':
            $archetype = "The Quantum Explorer 🔬 (Medicine, Biotechnology & Research)";
            break;
        case 'biz':
            $archetype = "The Venture Catalyst 💼 (Entrepreneurship, Finance & Strategy)";
            break;
        default:
            $archetype = "The Fusion Catalyst 🧠 (Multidisciplinary Thinker Profile)";
            break;
    }

    // Update 'user' table record instantly with matching identifier column configuration
    if ($conn) {
        $query = "UPDATE user SET fun_quiz_status = 'Completed', fun_quiz_result = ? WHERE u_id = ?";
        $stmt = $conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param("si", $archetype, $u_id);
            $stmt->execute();
            $stmt->close();
        }
    }
    $quiz_completed = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pathfinder | Future Alchemist Challenge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: white; display: flex; align-items: center; justify-content: center; padding: 40px 20px;
        }
        @keyframes gradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .quiz-container { width: 100%; max-width: 750px; background: rgba(255,255,255,0.15); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2); border-radius: 25px; padding: 40px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .quiz-title { font-size: 32px; font-weight: 700; color: #ffeaa7; margin-bottom: 5px; text-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .quiz-subtitle { font-size: 14px; opacity: 0.9; margin-bottom: 35px; }
        .q-card { background: rgba(0,0,0,0.18); padding: 22px; border-radius: 16px; margin-bottom: 25px; text-align: left; border: 1px solid rgba(255,255,255,0.1); }
        .q-text { font-weight: 600; margin-bottom: 14px; font-size: 16px; line-height: 1.4; color: #fff; }
        .opt { display: flex; align-items: center; gap: 12px; background: rgba(255,255,255,0.95); color: #2d3436; padding: 12px 16px; margin-top: 10px; border-radius: 10px; cursor: pointer; font-size: 14px; font-weight: 500; transition: 0.2s ease; }
        .opt:hover { background: #ffffff; transform: translateX(4px); }
        .opt input { transform: scale(1.15); cursor: pointer; accent-color: #e73c7e; }
        .btn-action { width: 100%; background: #2d3436; color: white; padding: 16px; border: none; border-radius: 14px; font-weight: 600; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; margin-top: 15px; transition: 0.3s; }
        .btn-action:hover { background: #000; letter-spacing: 0.5px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .result-badge { background: #ffeaa7; color: #d63031; padding: 18px 30px; border-radius: 15px; font-weight: 700; font-size: 20px; display: inline-block; margin: 25px 0; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
    </style>
</head>
<body>

    <div class="quiz-container">
        <div style="margin-bottom: 20px; font-size: 13px; text-align: right; opacity: 0.85;">
            <i class="fa-solid fa-school"></i> Tracking Code Context: <strong><?php echo htmlspecialchars($school_code); ?></strong>
        </div>

        <?php if (!$quiz_completed): ?>
            <h1 class="quiz-title">🔮 The Future Alchemist Challenge</h1>
            <p class="quiz-subtitle">Welcome <strong><?php echo htmlspecialchars($username); ?></strong>! Answer these 10 real-world scenarios designed for Grade 8-12 builders to map out your strategic future path.</p>
            
            <form action="" method="POST">
                
                <div class="q-card">
                    <p class="q-text">1. If your high school gave you a budget to build any workshop, which project type are you hosting?</p>
                    <label class="opt"><input type="radio" name="q1" value="tech" required> Coding an automated drone system or video game engine.</label>
                    <label class="opt"><input type="radio" name="q1" value="arts"> Producing a creative short film or building a graphical UI showcase portfolio.</label>
                    <label class="opt"><input type="radio" name="q1" value="science"> Performing DNA isolation experiments or testing chemical interactions.</label>
                    <label class="opt"><input type="radio" name="q1" value="biz"> Setting up a mock business startup incubator selling custom merchandise.</label>
                </div>

                <div class="q-card">
                    <p class="q-text">2. Choose the phone app concept that you would find most interesting to build from scratch:</p>
                    <label class="opt"><input type="radio" name="q2" value="tech" required> An AI assistant model tool that handles daily tasks.</label>
                    <label class="opt"><input type="radio" name="q2" value="arts"> An interactive, highly visual digital sketch board canvas tool.</label>
                    <label class="opt"><input type="radio" name="q2" value="science"> A telemetry health app tracking heart rates and medical lab data metrics.</label>
                    <label class="opt"><input type="radio" name="q2" value="biz"> A dynamic modern stock-market trading simulation game platform.</label>
                </div>

                <div class="q-card">
                    <p class="q-text">3. When working on a group assignment project, what role do you naturally fall into?</p>
                    <label class="opt"><input type="radio" name="q3" value="tech" required> The data expert organizing tech slides, references, and backend structures.</label>
                    <label class="opt"><input type="radio" name="q3" value="arts"> The visual designer making the presentation slides look stunning.</label>
                    <label class="opt"><input type="radio" name="q3" value="science"> The analytical analyzer tracking down pure facts and technical proof patterns.</label>
                    <label class="opt"><input type="radio" name="q3" value="biz"> The project coordinator managing presentation timelines, budgets, and pitches.</label>
                </div>

                <div class="q-card">
                    <p class="q-text">4. Which elective high school class subject excites you the most?</p>
                    <label class="opt"><input type="radio" name="q4" value="tech" required> Computer Science / Logic Foundations.</label>
                    <label class="opt"><input type="radio" name="q4" value="arts"> Fine Arts / Graphic Design / Media Studies.</label>
                    <label class="opt"><input type="radio" name="q4" value="science"> Physics / Biochemistry / Biotechnology Chemistry.</label>
                    <label class="opt"><input type="radio" name="q4" value="biz"> Business Management / Economics / Entrepreneurship Foundations.</label>
                </div>

                <div class="q-card">
                    <p class="q-text">5. If you were scrolling through your feed, what news headline would make you stop and click?</p>
                    <label class="opt"><input type="radio" name="q5" value="tech" required> "New Open-Source Language Model Breakthrough Changes Automation Forever."</label>
                    <label class="opt"><input type="radio" name="q5" value="arts"> "Behind the Scenes of the New Cinematic Masterpiece Animation Studio Work."</label>
                    <label class="opt"><input type="radio" name="q5" value="science"> "Laboratory Testing Synthesizes Treatment Targeted to End Genetic Illnesses."</label>
                    <label class="opt"><input type="radio" name="q5" value="biz"> "Teen Startup Founders Secure Venture Capital Funding for Circular Economy App."</label>
                </div>

                <div class="q-card">
                    <p class="q-text">6. Imagine a severe server crash or structural bug happens. What is your troubleshooting style?</p>
                    <label class="opt"><input type="radio" name="q6" value="tech" required> Dive into code loops, inspecting architecture variables until it compiles.</label>
                    <label class="opt"><input type="radio" name="q6" value="arts"> Focus on user-impact experience, designing helpful status pages immediately.</label>
                    <label class="opt"><input type="radio" name="q6" value="science"> Formulate a series of structured testing hypotheses to isolate the failure point.</label>
                    <label class="opt"><input type="radio" name="q6" value="biz"> Convene a rapid response team meeting to reallocate operational responsibilities.</label>
                </div>

                <div class="q-card">
                    <p class="q-text">7. Pick a dream weekend activity that sounds most engaging to you:</p>
                    <label class="opt"><input type="radio" name="q7" value="tech" required> Participating in an all-night programming hackathon competition.</label>
                    <label class="opt"><input type="radio" name="q7" value="arts"> Visiting a high-concept art gallery show or recording audio/video mixes.</label>
                    <label class="opt"><input type="radio" name="q7" value="science"> Exploring astronomy tracking systems or reading evolutionary science journals.</label>
                    <label class="opt"><input type="radio" name="q7" value="biz"> Drafting sales strategy workflows or pitching items to local market buyers.</label>
                </div>

                <div class="q-card">
                    <p class="q-text">8. How do you feel about working with large numbers, charts, and mathematics datasets?</p>
                    <label class="opt"><input type="radio" name="q8" value="tech" required> I like using math to write optimization scripts or geometric rendering loops.</label>
                    <label class="opt"><input type="radio" name="q8" value="arts"> I prefer using visual graphics to tell data stories instead of raw formulas.</label>
                    <label class="opt"><input type="radio" name="q8" value="science"> I like analyzing dataset graphs to understand physical laws and natural metrics.</label>
                    <label class="opt"><input type="radio" name="q8" value="biz"> I like managing revenue spreadsheets to calculate profit margins and business growth.</label>
                </div>

                <div class="q-card">
                    <p class="q-text">9. Which super-power would be coolest to use in your future day-to-day career path?</p>
                    <label class="opt"><input type="radio" name="q9" value="tech" required> Instant telepathic connection to manipulate digital systems and networks.</label>
                    <label class="opt"><input type="radio" name="q9" value="arts"> The ability to manifest physical structures out of thin air just by imagining them.</label>
                    <label class="opt"><input type="radio" name="q9" value="science"> Microscopic x-ray vision to analyze microscopic cells and molecular compounds instantly.</label>
                    <label class="opt"><input type="radio" name="q9" value="biz"> The power to read minds and always know exactly what consumers want to buy.</label>
                </div>

                <div class="q-card">
                    <p class="q-text">10. Ultimately, what type of footprint do you want to leave behind on your school profile?</p>
                    <label class="opt"><input type="radio" name="q10" value="tech" required> Having built core systems or innovative digital tools that people use daily.</label>
                    <label class="opt"><input type="radio" name="q10" value="arts"> Having designed impactful campaigns, creative concepts, or moving media.</label>
                    <label class="opt"><input type="radio" name="q10" value="science"> Having expanded human knowledge through discoveries or healthcare solutions.</label>
                    <label class="opt"><input type="radio" name="q10" value="biz"> Having scaled a sustainable operation or business enterprise from the ground up.</label>
                </div>

                <button type="submit" name="submit_fun_quiz" class="btn-action">Compile Assessment Metrics</button>
            </form>
            
        <?php else: ?>
            <div style="animation: fadeIn 0.5s ease-out; text-align: center;">
                <i class="fa-solid fa-wand-magic-sparkles" style="font-size: 65px; color: #55efc4; margin-bottom: 20px;"></i>
                <h2>Career Profile Compiled!</h2>
                <p style="font-size: 14px; opacity: 0.9; margin-top: 8px;">Your high-school performance metric diagnostic archetype label is:</p>
                
                <div class="result-badge"><?php echo htmlspecialchars($archetype); ?></div>
                
                <p style="font-size: 13.5px; opacity: 0.85; max-width: 550px; margin: 0 auto 25px; line-height: 1.6;">
                    Fantastic job, @<?php echo htmlspecialchars($username); ?>! This dynamic interest indicator profile has been streamed securely to your <strong>Teacher Dashboard</strong> and institutional <strong>Counselor Panel</strong> for career-path planning.
                </p>
                
                <a href="studenthome.php" class="btn-action"><i class="fa-solid fa-house"></i> Return to Student Dashboard Home</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>