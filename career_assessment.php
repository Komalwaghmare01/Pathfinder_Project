<?php
session_start();
if(!isset($_SESSION['login_user'])) {
    header("location:studentlogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Discovery | Pathfinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --accent: #e73c7e;
            --bg: #f8fafc;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            /* Matching your Blooming Gradient Theme */
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Glassmorphism Container */
        .glass-container {
            width: 90%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            margin: 50px 0;
            padding: 50px;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .header-box { text-align: center; margin-bottom: 40px; }
        .header-box h1 { color: #1e293b; font-size: 32px; font-weight: 800; }
        .header-box p { color: #64748b; margin-top: 10px; }

        /* Progress Bar */
        .progress-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }
        .progress-step {
            width: 35px; height: 35px;
            background: #e2e8f0;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; color: #64748b; z-index: 2;
            transition: 0.3s;
        }
        .progress-step.active { background: var(--primary); color: white; transform: scale(1.2); }

        /* Form Styling */
        .step-content { display: none; }
        .step-content.active { display: block; animation: fadeIn 0.5s ease; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h3 { margin-bottom: 20px; color: #334155; font-size: 20px; display: flex; align-items: center; gap: 10px; }
        h3 i { color: var(--primary); }

        .input-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #475569; font-size: 14px; }
        
        input, select, textarea {
            width: 100%; padding: 14px;
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            background: #f8fafc;
            font-size: 15px; transition: 0.3s; outline: none;
        }
        input:focus { border-color: var(--primary); background: white; }

        /* Professional Radio Cards */
        .radio-flex { display: flex; gap: 15px; margin-top: 10px; }
        .radio-card {
            flex: 1;
            position: relative;
        }
        .radio-card input { display: none; }
        .radio-card label {
            background: #f8fafc;
            border: 2px solid #f1f5f9;
            padding: 15px; text-align: center;
            border-radius: 15px; cursor: pointer;
            transition: 0.3s; margin: 0;
        }
        .radio-card input:checked + label {
            border-color: var(--primary);
            background: #eef2ff;
            color: var(--primary);
        }

        /* Buttons */
        .btn-group { display: flex; justify-content: space-between; margin-top: 40px; gap: 20px; }
        button {
            padding: 15px 30px; border-radius: 15px;
            border: none; font-weight: 700; cursor: pointer;
            transition: 0.3s; font-size: 16px;
        }
        .btn-next { background: var(--primary); color: white; flex: 2; }
        .btn-prev { background: #f1f5f9; color: #64748b; flex: 1; }
        button:hover { opacity: 0.9; transform: translateY(-2px); }
        
        .submit-btn { background: #10b981; color: white; width: 100%; }
    </style>
</head>
<body>

    <div class="glass-container">
        <div class="header-box">
            <h1>Career Discovery</h1>
            <p>Let's find the path that fits your passion.</p>
        </div>

        <div class="progress-container">
            <div class="progress-step active" id="step1-mark">1</div>
            <div class="progress-step" id="step2-mark">2</div>
            <div class="progress-step" id="step3-mark">3</div>
            <div class="progress-step" id="step4-mark">4</div>
        </div>

        <form action="save_assessment.php" method="POST" id="careerForm">
            
            <div class="step-content active" id="step1">
                <h3><i class="fa fa-user"></i> Basic Information</h3>
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Enter your full name" required>
                </div>
                <div class="input-group">
                    <label>Current Grade / Class</label>
                    <input type="text" name="class" placeholder="e.g. 12th Grade">
                </div>
                <div class="input-group">
                    <label>Academic Stream</label>
                    <select name="stream">
                        <option value="">Select your stream</option>
						 <option value="">8th</option>
						  <option value="">9th</option>
						<option value="">10th state board</option>
						<option value="">10th central board</option>
                        <option>Science</option>
                        <option>Commerce</option>
                        <option>Arts / Humanities</option>
						<option>dance / singing</option>
						<option>Painting / Humanities</option>
                    </select>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn-next" onclick="nextStep(2)">Next Section <i class="fa fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="step-content" id="step2">
                <h3><i class="fa fa-heart"></i> Academic Interests</h3>
                <div class="input-group">
                    <label>Which subjects do you enjoy the most?</label>
                    <textarea name="fav_subjects" rows="3"></textarea>
                </div>
                <div class="input-group">
                    <label>Desired Career Field</label>
                    <select name="career_field">
                        <option value="">Choose your dream field</option>
						<option>sports</option>
						<option>civil services</option>
                        <option>Technology & IT</option>
                        <option>Medical & Healthcare</option>
                        <option>Business & Finance</option>
                        <option>Arts & Design</option>
                        <option>Aviation & Defense</option>
                    </select>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn-prev" onclick="nextStep(1)">Previous</button>
                    <button type="button" class="btn-next" onclick="nextStep(3)">Next Section</button>
                </div>
            </div>

            <div class="step-content" id="step3">
                <h3><i class="fa fa-brain"></i> Awareness & Mindset</h3>
                <label>Do you feel confused about your future career?</label>
                <div class="radio-flex">
                    <div class="radio-card">
                        <input type="radio" name="confused" value="Yes" id="conf1">
                        <label for="conf1">Yes, Very</label>
                    </div>
                    <div class="radio-card">
                        <input type="radio" name="confused" value="No" id="conf2">
                        <label for="conf2">No, I'm Clear</label>
                    </div>
                </div>

                <div class="input-group" style="margin-top:25px;">
                    <label>Current Stress Level</label>
                    <div class="radio-flex">
                        <div class="radio-card">
                            <input type="radio" name="stress" value="Low" id="s1">
                            <label for="s1">Low</label>
                        </div>
                        <div class="radio-card">
                            <input type="radio" name="stress" value="High" id="s2">
                            <label for="s2">High</label>
                        </div>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn-prev" onclick="nextStep(2)">Previous</button>
                    <button type="button" class="btn-next" onclick="nextStep(4)">Almost Done</button>
                </div>
            </div>

            <div class="step-content" id="step4">
                <h3><i class="fa fa-check-circle"></i> Final Step</h3>
                <p style="color: #64748b; margin-bottom:20px;">Would you like to request a 1-on-1 counseling session with our expert?</p>
                <select name="session">
                    <option>Yes, please schedule one</option>
                    <option>No, just submit my assessment</option>
                    <option>Maybe later</option>
                </select>
                <div class="btn-group">
                    <button type="button" class="btn-prev" onclick="nextStep(3)">Previous</button>
                    <button type="submit" class="submit-btn">Finish & Submit Assessment</button>
                </div>
            </div>

        </form>
    </div>

    <script>
        function nextStep(step) {
            // Hide all steps
            document.querySelectorAll('.step-content').forEach(s => s.classList.remove('active'));
            // Show target step
            document.getElementById('step' + step).classList.add('active');
            
            // Update progress markers
            document.querySelectorAll('.progress-step').forEach((m, idx) => {
                if(idx < step) m.classList.add('active');
                else m.classList.remove('active');
            });
        }
    </script>
</body>
</html>