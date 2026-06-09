<?php
session_start();
include("config.php");

/* CHECK LOGIN */
if(!isset($_SESSION['login_user'])) {
    header("location:studentlogin.php");
    exit();
}

$username = $_SESSION['login_user'];
$student_id = $_SESSION['student_id'] ?? 1;

/* =========================================
PROFILE IMAGE UPLOAD SYSTEM
========================================= */

if (isset($_FILES['student_avatar_file'])) {

    header('Content-Type: application/json');

    $upload_dir = 'uploads/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $file_extension = strtolower(pathinfo($_FILES['student_avatar_file']['name'], PATHINFO_EXTENSION));

    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($file_extension, $allowed_extensions)) {

        echo json_encode([
            'success' => false,
            'error' => 'Invalid image format.'
        ]);

        exit;
    }

    $target_file = $upload_dir . 'student_' . $student_id . '_profile.' . $file_extension;

    if (move_uploaded_file($_FILES['student_avatar_file']['tmp_name'], $target_file)) {

        $timestamped_url = $target_file . '?v=' . time();

        $_SESSION['student_profile_pic'] = $timestamped_url;

        echo json_encode([
            'success' => true,
            'url' => $timestamped_url
        ]);

    } else {

        echo json_encode([
            'success' => false,
            'error' => 'Upload failed.'
        ]);
    }

    exit;
}

$my_profile_photo = !empty($_SESSION['student_profile_pic'])
    ? $_SESSION['student_profile_pic']
    : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PathFinder Student Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

:root{
    --primary: linear-gradient(135deg,#2563eb,#7c3aed);
    --sidebar:#0f172a;
    --bg:#f8fafc;
    --card:#ffffff;
    --border:#e2e8f0;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Plus Jakarta Sans',sans-serif;
}

body{
    background:var(--bg);
    display:flex;
    color:#1e293b;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;
    background:var(--sidebar);
    position:fixed;
    overflow-y:auto;
    padding:25px 20px;
}

.logo{
    color:white;
    font-size:28px;
    font-weight:800;
    margin-bottom:30px;
}

.profile-card{
    background:rgba(255,255,255,0.06);
    padding:20px;
    border-radius:20px;
    text-align:center;
    margin-bottom:25px;
}

.avatar-wrapper{
    width:70px;
    height:70px;
    margin:auto;
    position:relative;
    cursor:pointer;
}

.avatar-wrapper img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
    border:3px solid #38bdf8;
}

.profile-card h4{
    color:white;
    margin-top:12px;
}

.profile-card p{
    color:#38bdf8;
    font-size:12px;
    font-weight:700;
}

.menu-label{
    color:#64748b;
    font-size:11px;
    margin:18px 0 10px 10px;
    text-transform:uppercase;
    font-weight:700;
}

.nav-item{
    display:flex;
    align-items:center;
    gap:12px;
    padding:13px 15px;
    border-radius:12px;
    color:#cbd5e1;
    text-decoration:none;
    margin-bottom:6px;
    transition:0.3s;
}

.nav-item:hover,
.nav-item.active{
    background:rgba(255,255,255,0.08);
    color:white;
}

/* MAIN */

.main{
    margin-left:260px;
    width:calc(100% - 260px);
    padding:35px;
}

/* HERO */

.hero{
    background:var(--primary);
    padding:40px;
    border-radius:25px;
    color:white;
    margin-bottom:30px;
}

.hero h1{
    font-size:32px;
    margin-bottom:8px;
}

/* FEATURE GRID */

.feature-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:35px;
}

.card{
    background:white;
    border-radius:22px;
    padding:30px 20px;
    text-align:center;
    text-decoration:none;
    color:#111827;
    border:1px solid var(--border);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-7px);
}

.card img{
    width:65px;
    height:65px;
    margin-bottom:15px;
}

.card h3{
    margin-bottom:10px;
}

.card p{
    font-size:13px;
    color:#64748b;
    margin-bottom:18px;
}

.btn{
    display:inline-block;
    background:#eff6ff;
    color:#2563eb;
    padding:9px 18px;
    border-radius:10px;
    font-size:12px;
    font-weight:700;
}

/* CHART */

.analytics{
    background:white;
    border-radius:25px;
    padding:30px;
    border:1px solid var(--border);
}

/* NOTIFICATION SYSTEM */

.notification-wrapper{
    position:fixed;
    top:25px;
    right:35px;
    z-index:999;
}

.notification-bell{
    width:60px;
    height:60px;
    background:white;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    position:relative;
}

.notification-bell i{
    font-size:22px;
    color:#2563eb;
}

.notification-count{
    position:absolute;
    top:-5px;
    right:-5px;
    width:25px;
    height:25px;
    border-radius:50%;
    background:red;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:11px;
    font-weight:700;
}

.notification-dropdown{
    width:380px;
    max-height:500px;
    overflow-y:auto;
    background:white;
    position:absolute;
    top:75px;
    right:0;
    border-radius:20px;
    padding:20px;
    display:none;
    box-shadow:0 20px 50px rgba(0,0,0,0.12);
}

.notification-dropdown.active{
    display:block;
}

.notify-card{
    background:#f8fafc;
    padding:18px;
    border-radius:15px;
    margin-bottom:15px;
    border-left:5px solid #2563eb;
}

.notify-card h4{
    margin-bottom:8px;
}

.notify-card p{
    font-size:13px;
    color:#64748b;
    line-height:1.5;
    margin-bottom:10px;
}

.notify-card a{
    display:inline-block;
    background:var(--primary);
    color:white;
    text-decoration:none;
    padding:10px 15px;
    border-radius:10px;
    font-size:12px;
    font-weight:700;
}

.notify-time{
    display:block;
    margin-top:10px;
    font-size:11px;
    color:#94a3b8;
}

/* =========================================
   PATHFINDER AI FLOATING WIDGET STYLES
========================================= */

.ai-widget-container {
    position: fixed;
    bottom: 25px;
    right: 35px;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
}

.ai-toggle-btn {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.3);
    transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.ai-toggle-btn:hover {
    transform: scale(1.08);
}

.ai-chat-window {
    width: 380px;
    height: 520px;
    background: white;
    border-radius: 24px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    border: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    margin-bottom: 20px;
    transform: translateY(20px) scale(0.95);
    opacity: 0;
    pointer-events: none;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.ai-chat-window.active {
    transform: translateY(0) scale(1);
    opacity: 1;
    pointer-events: auto;
}

.ai-header {
    background: var(--primary);
    padding: 20px;
    color: white;
    display: flex;
    align-items: center;
    gap: 12px;
}

.ai-header i {
    font-size: 22px;
}

.ai-header-info h3 {
    font-size: 16px;
    font-weight: 700;
}

.ai-header-info p {
    font-size: 11px;
    opacity: 0.8;
}

.ai-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.ai-msg {
    max-width: 80%;
    padding: 12px 16px;
    border-radius: 16px;
    font-size: 13px;
    line-height: 1.5;
    word-wrap: break-word;
}

.ai-msg.bot {
    background: white;
    color: #1e293b;
    align-self: flex-start;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    border: 1px solid var(--border);
}

.ai-msg.user {
    background: #2563eb;
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 4px;
}

.ai-input-area {
    padding: 15px;
    background: white;
    border-top: 1px solid var(--border);
    display: flex;
    gap: 10px;
}

.ai-input-area input {
    flex: 1;
    border: 1px solid var(--border);
    padding: 12px 16px;
    border-radius: 12px;
    outline: none;
    font-size: 13px;
    transition: 0.2s;
}

.ai-input-area input:focus {
    border-color: #2563eb;
}

.ai-send-btn {
    background: #eff6ff;
    color: #2563eb;
    border: none;
    width: 42px;
    height: 42px;
    border-radius: 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    transition: 0.2s;
}

.ai-send-btn:hover {
    background: #2563eb;
    color: white;
}

.ai-typing-indicator {
    align-self: flex-start;
    background: white;
    padding: 12px 16px;
    border-radius: 16px;
    border-bottom-left-radius: 4px;
    border: 1px solid var(--border);
    display: none;
    gap: 4px;
}

.ai-typing-indicator span {
    width: 6px;
    height: 6px;
    background: #94a3b8;
    border-radius: 50%;
    animation: aiBounce 1.4s infinite ease-in-out both;
}

.ai-typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
.ai-typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

@keyframes aiBounce {
    0%, 80%, 100% { transform: scale(0); }
    40% { transform: scale(1); }
}

@media(max-width:1100px){
    .feature-grid{
        grid-template-columns:repeat(2,1fr);
    }
    .ai-chat-window {
        width: calc(100vw - 40px);
        right: 20px;
    }
}

</style>

</head>

<body>

<input type="file" id="studentAvatarFileSelector" accept="image/*" style="display:none;">

<div class="notification-wrapper">

    <div class="notification-bell" onclick="toggleNotifications()">

        <i class="fa-solid fa-bell"></i>

        <div class="notification-count" id="notificationCount">
            0
        </div>

    </div>

    <div class="notification-dropdown" id="notificationDropdown">

        <h3 style="margin-bottom:20px;">Live Notifications</h3>

        <div id="notificationContainer"></div>

    </div>

</div>

<aside class="sidebar">

<div class="logo">PathFinder</div>

<div class="profile-card">

    <div class="avatar-wrapper" onclick="openStudentImageBrowser()">

        <img id="studentSidebarAvatar"
        src="<?php echo htmlspecialchars($my_profile_photo); ?>">

    </div>

    <h4><?php echo htmlspecialchars($username); ?></h4>

    <p>Diamond Member</p>

</div>

<div class="menu-label">Main</div>

<a href="#" class="nav-item active">
<i class="fa-solid fa-house"></i> Overview
</a>

<a href="studentquiz.php" class="nav-item">
📝 Career Assessment
</a>

<a href="studentquiz.php" class="nav-item">
📝Student Quiz
</a>

<a href="career_form.php" class="nav-item">
📄 Career Form
</a>

<a href="student_progress.php" class="nav-item">
📊 My Progress
</a>

<a href="attendance.php" class="nav-item">
✅ Attendance
</a>

<div class="menu-label">Counseling</div>

<a href="video_call.php" class="nav-item">
<i class="fa-solid fa-video"></i> Live Consultation
</a>

<a href="student_counseling.php" class="nav-item">
📅 Book Counseling
</a>

<a href="teacher_schedule.php" class="nav-item">
⏰ My Schedule
</a>

<a href="unified_chat.php" class="nav-item">
💬 3 Way Messages
</a>

<div class="menu-label">Career Areas</div>

<a href="medical.php" class="nav-item">🩺 Medical</a>
<a href="engineering.php" class="nav-item">💻 Engineering</a>
<a href="sports.php" class="nav-item">🏏 Sports</a>
<a href="arts.php" class="nav-item">🎨 Arts</a>
<a href="business.php" class="nav-item">💼 Business</a>
<a href="resources.php" class="nav-item">📚 Many More</a>

<div class="menu-label">System</div>

<a href="profile_home.php" class="nav-item">
👤 Profile
</a>

<a href="logout.php" class="nav-item" style="color:#fb7185;">
<i class="fa-solid fa-power-off"></i> Logout
</a>

</aside>

<main class="main">

<div class="hero">

    <h1>
        Welcome back,
        <?php echo htmlspecialchars($username); ?> 👋
    </h1>

    <p>
        Your real-time career analytics show a 15% increase in progress this month.
    </p>

</div>

<div class="feature-grid">

<a href="career_assessment.php" class="card">
<img src="https://cdn-icons-png.flaticon.com/512/1904/1904425.png">
<h3>Assessment</h3>
<p>Analyze strengths and discover career paths.</p>
<span class="btn">Start Test</span>
</a>

<a href="student_counseling.php" class="card">
<img src="https://cdn-icons-png.flaticon.com/512/3063/3063822.png">
<h3>Counseling</h3>
<p>Book one-on-one mentor sessions.</p>
<span class="btn">Apply Now</span>
</a>

<a href="my_schedule.php" class="card">
<img src="https://cdn-icons-png.flaticon.com/512/3652/3652191.png">
<h3>My Schedule</h3>
<p>Manage upcoming meetings.</p>
<span class="btn">View All</span>
</a>

<a href="student_progress.php" class="card">
<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
<h3>Progress</h3>
<p>Track milestones and goals.</p>
<span class="btn">Track Now</span>
</a>

</div>

<div class="analytics">

<h3 style="margin-bottom:20px;">My Progress</h3>

<canvas id="progressChart" height="100"></canvas>

</div>

</main>

<div class="ai-widget-container">
    
    <div class="ai-chat-window" id="aiChatWindow">
        <div class="ai-header">
            <i class="fa-solid fa-robot"></i>
            <div class="ai-header-info">
                <h3>Pathfinder AI</h3>
                <p>Online • Student Assistant</p>
            </div>
        </div>
        
        <div class="ai-messages" id="aiMessageContainer">
            <div class="ai-msg bot">
                Hello! I am your Pathfinder Student Assistant. How can I help you discover your career strengths, mapping options, or upcoming sessions today?
            </div>
            
            <div class="ai-typing-indicator" id="aiTypingIndicator">
                <span></span><span></span><span></span>
            </div>
        </div>
        
        <div class="ai-input-area">
            <input type="text" id="aiUserInput" placeholder="Ask me anything..." onkeypress="handleAiKeyPress(event)">
            <button class="ai-send-btn" onclick="sendAiMessage()">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <div class="ai-toggle-btn" onclick="toggleAiChat()">
        <i class="fa-solid fa-comments" id="aiToggleIcon"></i>
    </div>
</div>

<script>

/* PROFILE IMAGE */

function openStudentImageBrowser(){
    document.getElementById('studentAvatarFileSelector').click();
}

document.getElementById('studentAvatarFileSelector').addEventListener('change',function(){

    if(this.files && this.files[0]){

        const formData = new FormData();

        formData.append('student_avatar_file', this.files[0]);

        fetch(window.location.href,{
            method:'POST',
            body:formData
        })

        .then(response => response.json())

        .then(data => {

            if(data.success){

                document.getElementById('studentSidebarAvatar').src = data.url;

            }else{

                alert(data.error);
            }
        });
    }
});

/* NOTIFICATION SYSTEM */

function toggleNotifications(){

    document.getElementById('notificationDropdown')
    .classList.toggle('active');
}

function loadNotifications(){

    fetch('fetch_notifications.php?user_id=<?php echo $student_id; ?>')

    .then(response => response.text())

    .then(data => {

        document.getElementById('notificationContainer').innerHTML = data;

        let total = document.querySelectorAll('.notify-card').length;

        document.getElementById('notificationCount').innerText = total;
    });
}

loadNotifications();

setInterval(loadNotifications,2000);

/* CHART */

const ctx = document.getElementById('progressChart').getContext('2d');

new Chart(ctx,{

    type:'line',

    data:{
        labels:['Jan','Feb','Mar','Apr','May','Jun','Jul'],

        datasets:[{

            label:'Progress',

            data:[12,19,15,30,42,38,55],

            borderColor:'#2563eb',

            backgroundColor:'rgba(37,99,235,0.1)',

            borderWidth:3,

            fill:true,

            tension:0.4,

            pointRadius:5,

            pointBackgroundColor:'#2563eb'
        }]
    },

    options:{
        responsive:true,

        plugins:{
            legend:{
                display:false
            }
        },

        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});

/* =========================================
   PATHFINDER AI RUNTIME SCRIPT LOGIC
========================================= */

function toggleAiChat() {
    const chatWin = document.getElementById('aiChatWindow');
    const toggleIcon = document.getElementById('aiToggleIcon');
    
    chatWin.classList.toggle('active');
    
    if(chatWin.classList.contains('active')) {
        toggleIcon.className = "fa-solid fa-xmark";
        document.getElementById('aiUserInput').focus();
    } else {
        toggleIcon.className = "fa-solid fa-comments";
    }
}

function handleAiKeyPress(e) {
    if(e.key === 'Enter') {
        sendAiMessage();
    }
}

function sendAiMessage() {
    const inputField = document.getElementById('aiUserInput');
    const userText = inputField.value.trim();
    
    if(!userText) return;
    
    inputField.value = '';
    
    // Append user message directly to viewport
    appendAiMessage(userText, 'user');
    
    // Render loading indicator
    const indicator = document.getElementById('aiTypingIndicator');
    const container = document.getElementById('aiMessageContainer');
    indicator.style.display = 'flex';
    container.scrollTop = container.scrollHeight;
    
    // Generate request body payload data
    const formData = new FormData();
    formData.append('message', userText);
    
    // SET TO STUDENT ROLE: Instructs endpoint to invoke student persona processing
    formData.append('role', 'student'); 

    // Fetch response via endpoint pipeline
    fetch('ai_endpoint.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        indicator.style.display = 'none';
        
        if(data.status === 'success') {
            appendAiMessage(data.reply, 'bot', true);
        } else {
            appendAiMessage('Error: ' + data.message, 'bot');
        }
    })
    .catch(err => {
        indicator.style.display = 'none';
        appendAiMessage('Network processing error. Please try again.', 'bot');
    });
}

function appendAiMessage(text, sender, isHTML = false) {
    const container = document.getElementById('aiMessageContainer');
    const indicator = document.getElementById('aiTypingIndicator');
    
    const msgDiv = document.createElement('div');
    msgDiv.classList.add('ai-msg', sender);
    
    if(isHTML) {
        msgDiv.innerHTML = text;
    } else {
        msgDiv.innerText = text;
    }
    
    container.insertBefore(msgDiv, indicator);
    container.scrollTop = container.scrollHeight;
}

</script>

</body>
</html>