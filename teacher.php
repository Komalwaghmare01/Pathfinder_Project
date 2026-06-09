<?php
session_start();
include('config.php');
mysqli_report(MYSQLI_REPORT_OFF);

/*
|--------------------------------------------------------------------------
| config.php creates $con
| This dashboard uses $conn
|--------------------------------------------------------------------------
*/
$conn = $con;

// Check database connection
if (!isset($conn) || !$conn) {
    die("Database connection failed. Please check config.php");
}

// =====================================================
// TEACHER SESSION DATA
// =====================================================
$teacher_id   = $_SESSION['teacher_id'] ?? 1;
$teacher_name = $_SESSION['teacher_name'] ?? '';
$teacher_role = 'Career Guidance Teacher';

// =====================================================
// ASYNCHRONOUS AVATAR UPLOAD (AJAX Gateway)
// =====================================================
if (isset($_FILES['teacher_avatar_file'])) {
    header('Content-Type: application/json');
    $upload_dir = 'uploads/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['teacher_avatar_file']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        echo json_encode(['success' => false, 'error' => 'Invalid image format. Allowed: JPG, PNG, GIF']);
        exit;
    }
    
    $target_file = $upload_dir . 'teacher_' . $teacher_id . '_profile.' . $file_extension;
    
    if (move_uploaded_file($_FILES['teacher_avatar_file']['tmp_name'], $target_file)) {
        $timestamped_url = $target_file . '?v=' . time(); 
        $_SESSION['teacher_profile_pic'] = $timestamped_url;
        echo json_encode(['success' => true, 'url' => $timestamped_url]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to save file to directory paths.']);
    }
    exit;
}

$my_profile_photo = !empty($_SESSION['teacher_profile_pic']) ? $_SESSION['teacher_profile_pic'] : 'https://i.pravatar.cc/150?img=12';

// =====================================================
// REUSABLE FUNCTION TO GET COUNTS
// =====================================================
function getCount($conn, $query)
{
    try {
        $result = mysqli_query($conn, $query);
        if (!$result) return 0;
        $row = mysqli_fetch_assoc($result);
        return ($row && isset($row['total'])) ? (int)$row['total'] : 0;
    } catch (mysqli_sql_exception $e) {
        return 0;
    }
}

// =====================================================
// DASHBOARD COUNTS
// =====================================================
$total_students = getCount($conn, "SELECT COUNT(*) AS total FROM user WHERE u_flag = 1");
$total_forms = getCount($conn, "SELECT COUNT(*) AS total FROM save_assessment");
$total_counseling = getCount($conn, "SELECT COUNT(*) AS total FROM counseling_needed");
$total_sessions = getCount($conn, "SELECT COUNT(*) AS total FROM counseling_schedule WHERE session_date >= CURDATE()");
$total_notifications = getCount($conn, "SELECT COUNT(*) AS total FROM notifications WHERE role = 'teacher' AND is_read = 0");
$total_messages = getCount($conn, "SELECT COUNT(*) AS total FROM messages WHERE receiver_role = 'teacher' AND status = 'unread'");

$recent_requests = false;
try {
    $recent_requests = mysqli_query($conn, "SELECT id, student_name, class, career_field, session_request FROM save_assessment ORDER BY id DESC LIMIT 5");
} catch (mysqli_sql_exception $e) { $recent_requests = false; }

$today_schedule = false;
try {
    $today_schedule = mysqli_query($conn, "SELECT session_time, student_name, session_type FROM counseling_schedule WHERE session_date = CURDATE() ORDER BY session_time ASC LIMIT 5");
} catch (mysqli_sql_exception $e) { $today_schedule = false; }

$latest_notifications = false;
try {
    $latest_notifications = mysqli_query($conn, "SELECT title, message FROM notifications WHERE role = 'teacher' ORDER BY id DESC LIMIT 5");
} catch (mysqli_sql_exception $e) { $latest_notifications = false; }

// =====================================================
// TEACHER OBSERVATION SUBMISSION
// =====================================================
if(isset($_POST['submit_observation']))
{
    $parent_username = trim($_POST['parent_username']);
    $student_name = trim($_POST['student_name']);
    $student_grade = trim($_POST['student_grade']);
    $teacher_dept = trim($_POST['teacher_dept']);
    $category = trim($_POST['category']);
    $observation_details = trim($_POST['observation_details']);
    $teacher_name = $_SESSION['teacher_name'] ?? 'Teacher';

    $insert_sql = "INSERT INTO teacher_observations (parent_username, student_name, student_grade, teacher_name, teacher_dept, category, observation_details) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_sql);
    mysqli_stmt_bind_param($stmt, "sssssss", $parent_username, $student_name, $student_grade, $teacher_name, $teacher_dept, $category, $observation_details);

    if(mysqli_stmt_execute($stmt)) { $success_message = "Observation submitted successfully!"; }
    else { $error_message = "Failed to submit observation."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #eef2f7; display: flex; min-height: 100vh; position: relative; }
        
        /* Sidebar Navigation Layout Wrapper */
        .sidebar { width: 290px; background: linear-gradient(180deg, #0f172a, #1e293b); color: white; padding: 15px; position: fixed; height: 100vh; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; z-index: 100; }
        .sidebar-top-scroll { overflow-y: auto; flex-grow: 1; margin-bottom: 10px; padding-right: 4px; }
        
        /* Modern Scrollbar styling rules */
        .sidebar-top-scroll::-webkit-scrollbar, .ai-sidebar-chat::-webkit-scrollbar { width: 4px; }
        .sidebar-top-scroll::-webkit-scrollbar-thumb, .ai-sidebar-chat::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

        .logo { display: flex; align-items: center; gap: 10px; margin-bottom: 25px; margin-top: 5px; }
        .logo i { font-size: 26px; color: #60a5fa; }
        .logo h2 { font-size: 22px; }
        
        .teacher-profile { background: rgba(255, 255, 255, 0.05); padding: 12px; border-radius: 12px; text-align: center; margin-bottom: 20px; }
        .avatar-interactive-wrapper { position: relative; width: 70px; height: 70px; margin: 0 auto 8px auto; cursor: pointer; border-radius: 50%; background: #151f32; overflow: hidden; }
        .avatar-interactive-wrapper img { width: 100%; height: 100%; border-radius: 50%; border: 2px solid #60a5fa; object-fit: cover; transition: all 0.25s ease; }
        .avatar-interactive-wrapper:hover img { filter: brightness(0.5); }
        .avatar-interactive-wrapper::after { content: '\f030'; font-family: 'Font Awesome 6 Free'; font-weight: 900; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #ffffff; font-size: 14px; opacity: 0; transition: opacity 0.25s ease; pointer-events: none; }
        .avatar-interactive-wrapper:hover::after { opacity: 1; }
        .teacher-profile h3 { font-size: 15px; margin-top: 5px; font-weight: 600; }
        .teacher-profile p { font-size: 12px; color: #cbd5e1; }
        
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 6px; }
        .sidebar-menu li a { text-decoration: none; color: #cbd5e1; display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 10px; transition: 0.2s; font-size: 14px; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background: #3b82f6; color: white; transform: translateX(3px); }
        
        /* Main Right Side Content Container Layout spacing rules */
        .main-content { margin-left: 290px; width: calc(100% - 290px); padding: 25px; }
        .topbar { background: white; border-radius: 18px; padding: 18px 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 5px 18px rgba(0,0,0,0.08); margin-bottom: 25px; }
        .topbar-left h1 { color: #0f172a; font-size: 28px; }
        .topbar-left p { color: #64748b; margin-top: 5px; }
        .topbar-right { display: flex; align-items: center; gap: 20px; }
        .notification { position: relative; font-size: 20px; color: #334155; text-decoration: none; }
        .notification span { position: absolute; top: -8px; right: -10px; background: red; color: white; font-size: 11px; width: 18px; height: 18px; border-radius: 50%; display: flex; justify-content: center; align-items: center; }
        
        /* Quick Dashboard Visual Counters Grid block styling */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: linear-gradient(135deg, #4f46e5, #3b82f6); padding: 22px; border-radius: 18px; color: white; box-shadow: 0 6px 18px rgba(0,0,0,0.1); }
        .stat-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .stat-top i { font-size: 28px; }
        .stat-card h2 { font-size: 32px; margin-bottom: 5px; }
        
        /* Grid Layout matching image config schema rules */
        .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
        .left-section, .right-section { display: flex; flex-direction: column; gap: 25px; }
        .card { background: white; border-radius: 18px; padding: 25px; box-shadow: 0 5px 18px rgba(0,0,0,0.08); }
        .card-header { margin-bottom: 20px; }
        .card-header h2 { color: #0f172a; font-size: 20px; }
        
        /* Teacher Input Form Alignment specifications */
        .observation-form { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .observation-form .full-width { grid-column: 1 / -1; }
        .observation-form input, .observation-form select, .observation-form textarea { width: 100%; padding: 14px; border: 1px solid #dbe2ea; border-radius: 12px; font-size: 14px; margin-top: 8px; }
        .observation-form textarea { resize: none; }
        .submit-observation-btn { background: #4f46e5; color: white; border: none; padding: 14px 20px; border-radius: 12px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .submit-observation-btn:hover { background: #4338ca; }
        
        /* Small cards and alerts formatting context rules */
        .schedule-item, .notice { background: #f8fafc; padding: 15px; border-radius: 14px; margin-bottom: 15px; }
        .schedule-item { border-left: 5px solid #3b82f6; }
        .notice { background: #eff6ff; }
        .schedule-item h4, .notice h4 { margin-bottom: 5px; color: #2563eb; }
        .schedule-item p, .notice p { font-size: 14px; color: #475569; }
        .logout-btn button { width: 100%; padding: 15px; border: none; border-radius: 14px; background: #ef4444; color: white; font-size: 16px; font-weight: 600; cursor: pointer; }
        .success-alert { background: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }
        .error-alert { background: #f8d7da; color: #842029; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }

        /* =====================================================
        FLOATING CHATBOT WIDGET STYLES (StudentHome Blueprint)
        ===================================================== */
        .chat-floating-badge { position: fixed; bottom: 25px; right: 25px; width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: white; font-size: 24px; cursor: pointer; box-shadow: 0 4px 16px rgba(59, 130, 246, 0.4); z-index: 999; transition: transform 0.25s ease, background 0.25s ease; }
        .chat-floating-badge:hover { transform: scale(1.08); }
        
        .chat-popup-window { position: fixed; bottom: 95px; right: 25px; width: 360px; height: 460px; background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 16px; display: none; flex-direction: column; box-shadow: 0 8px 32px rgba(0,0,0,0.35); z-index: 999; overflow: hidden; animation: popupScaleUp 0.25s cubic-bezier(0.34, 1.56, 0.64, 1); }
        @keyframes popupScaleUp {
            from { opacity: 0; transform: scale(0.8) translateY(20px); transform-origin: bottom right; }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .chat-popup-header { display: flex; align-items: center; justify-content: space-between; background: #1e293b; padding: 14px 18px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .chat-header-title { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #60a5fa; }
        .chat-header-status { width: 8px; height: 8px; background-color: #10b981; border-radius: 50%; box-shadow: 0 0 8px #10b981; }
        .chat-header-close { background: transparent; border: none; color: #94a3b8; font-size: 16px; cursor: pointer; transition: color 0.2s; }
        .chat-header-close:hover { color: #f1f5f9; }

        .ai-sidebar-chat { flex-grow: 1; overflow-y: auto; padding: 15px; display: flex; flex-direction: column; gap: 12px; background: #0f172a; scroll-behavior: smooth; }
        .ai-sidebar-chat::-webkit-scrollbar { width: 4px; }
        .ai-sidebar-chat::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

        .ai-side-msg { padding: 10px 14px; border-radius: 12px; font-size: 12px; line-height: 1.5; max-width: 85%; word-wrap: break-word; animation: messageSlideIn 0.2s ease-out; }
        @keyframes messageSlideIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .ai-side-bot { background: rgba(255,255,255,0.06); color: #f1f5f9; align-self: flex-start; border-bottom-left-radius: 2px; }
        .ai-side-user { background: #3b82f6; color: white; align-self: flex-end; border-bottom-right-radius: 2px; box-shadow: 0 2px 6px rgba(59, 130, 246, 0.2); }

        .ai-side-input-group { display: flex; gap: 8px; background: #1e293b; padding: 10px 14px; border-top: 1px solid rgba(255,255,255,0.08); align-items: center; }
        .ai-side-input-group input { flex: 1; background: transparent; border: none; color: white; font-size: 13px; outline: none; }
        .ai-side-input-group input::placeholder { color: #64748b; }
        .ai-side-input-group button { background: #3b82f6; border: none; color: white; border-radius: 8px; width: 32px; height: 32px; display: flex; justify-content: center; align-items: center; cursor: pointer; transition: background 0.2s; }
        .ai-side-input-group button:hover { background: #2563eb; }
    </style>
</head>
<body>

<input type="file" id="teacherAvatarFileSelector" accept="image/*" style="display: none;">

<div class="sidebar">
    <div class="sidebar-top-scroll">
        <div class="logo">
            <i class="fa-solid fa-graduation-cap"></i>
            <h2>PathFinder</h2>
        </div>
        
        <div class="teacher-profile">
            <div class="avatar-interactive-wrapper" onclick="openTeacherImageBrowser()">
                <img id="teacherSidebarAvatar" src="<?php echo htmlspecialchars($my_profile_photo); ?>" alt="Teacher Profile">
            </div>
            <h3><?php echo htmlspecialchars($teacher_name); ?></h3>
            <p><?php echo htmlspecialchars($teacher_role); ?></p>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="teacher.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a></li>
            <li><a href="filled_forms.php"><i class="fa-solid fa-file-lines"></i> Career Forms</a></li>
            <li><a href="counseling_needed.php"><i class="fa-solid fa-user-group"></i> Counseling Needed</a></li>
            <li><a href="teacher_schedule.php"><i class="fa-solid fa-calendar-days"></i> Counseling Schedule</a></li>
            <li><a href="teacher_attendance.php"><i class="fa-solid fa-clipboard-user"></i> Attendance</a></li>
            <li><a href="unified_chat.php"><i class="fa-solid fa-envelope"></i> 3 Way Messages</a></li>
            <li><a href="quiz_records.php"><i class="fa-solid fa-envelope"></i> Students Quiz</a></li>
			<li><a href="video_call.php"><i class="fa-solid fa-brain"></i> PathFinder Meet</a></li>
            <li><a href="notifications.php"><i class="fa-solid fa-bell"></i> Notifications</a></li>
            <li><a href="chat.php?user_id=2&role=student&name=Rahul"><i class="fa-solid fa-envelope"></i> Messages</a></li>
            <li><a href="feedback_requests.php"><i class="fa-solid fa-comments"></i> Feedback Requests</a></li>
        </ul>
    </div>

    <div style="margin-top: auto; padding: 5px;" class="logout-btn-container">
         <p style="font-size: 11px; text-align: center; color: #64748b;">Logged in as Educator</p>
    </div>
</div>

<div class="chat-floating-badge" id="chatFloatingBadge" onclick="toggleFloatingChatPopup()">
    <i class="fa-solid fa-comments"></i>
</div>

<div class="chat-popup-window" id="chatPopupWindow">
    <div class="chat-popup-header">
        <div class="chat-header-title">
            <i class="fa-solid fa-robot"></i> Pathfinder AI Assistant
            <span class="chat-header-status"></span>
        </div>
        <button type="button" class="chat-header-close" onclick="toggleFloatingChatPopup()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="ai-sidebar-chat" id="aiSidebarChatContainer">
        <div class="ai-side-msg ai-side-bot">
            Hello! As a Teacher, how can I assist your class guidance planning or choice configurations today?
        </div>
    </div>
    <div class="ai-side-input-group">
        <input type="text" id="aiSidebarInput" placeholder="Ask real-time AI..." onkeypress="handleSideAiKeyPress(event)">
        <button type="button" onclick="sendSideAiMessage()"><i class="fa-solid fa-paper-plane"></i></button>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Teacher Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($teacher_name); ?></p>
        </div>
        <div class="topbar-right">
            <a href="notifications.php" class="notification">
                <i class="fa-solid fa-bell"></i>
                <span id="badge-notifications"><?php echo $total_notifications; ?></span>
            </a>
            <a href="messages.php" class="notification">
                <i class="fa-solid fa-envelope"></i>
                <span id="badge-messages"><?php echo $total_messages; ?></span>
            </a>
        </div>
    </div>

    <div class="stats-grid">
        <a href="total_student.php" style="text-decoration: none; display: block;">
            <div class="stat-card">
                <div class="stat-top"><h3>Total Students</h3><i class="fa-solid fa-users"></i></div>
                <h2><?php echo $total_students; ?></h2>
                <p>Registered students</p>
            </div>
        </a>
        <a href="filled_forms.php" style="text-decoration: none; display: block;">
            <div class="stat-card">
                <div class="stat-top"><h3>Career Forms</h3><i class="fa-solid fa-file-circle-check"></i></div>
                <h2><?php echo $total_forms; ?></h2>
                <p>Submitted forms</p>
            </div>
        </a>
        <a href="counseling_needed.php" style="text-decoration: none; display: block;">
            <div class="stat-card">
                <div class="stat-top"><h3>Counseling Needed</h3><i class="fa-solid fa-user-doctor"></i></div>
                <h2><?php echo $total_counseling; ?></h2>
                <p>Students requiring support</p>
            </div>
        </a>
        <a href="teacher_schedule.php" style="text-decoration: none; display: block;">
            <div class="stat-card">
                <div class="stat-top"><h3>Sessions Booked</h3><i class="fa-solid fa-calendar-check"></i></div>
                <h2><?php echo $total_sessions; ?></h2>
                <p>Upcoming sessions</p>
            </div>
        </a>
    </div>

    <div class="dashboard-grid">
        <div class="left-section">
            <div class="card">
                <div class="card-header">
                    <h2><i class="fa-solid fa-user-pen"></i> Teacher Observation Panel</h2>
                </div>
                <?php if(isset($success_message)): ?><div class="success-alert"><?php echo $success_message; ?></div><?php endif; ?>
                <?php if(isset($error_message)): ?><div class="error-alert"><?php echo $error_message; ?></div><?php endif; ?>

                <form method="POST" class="observation-form">
                    <div><label>Parent Username</label><input type="text" name="parent_username" placeholder="Enter parent username" required></div>
                    <div><label>Student Name</label><input type="text" name="student_name" placeholder="Enter student name" required></div>
                    <div><label>Student Grade</label><input type="text" name="student_grade" placeholder="Enter grade" required></div>
                    <div><label>Teacher Department</label><input type="text" name="teacher_dept" placeholder="Enter department" required></div>
                    <div>
                        <label>Observation Category</label>
                        <select name="category" required>
                            <option value="">Select Category</option>
                            <option value="Academic Performance">Academic Performance</option>
                            <option value="Behavior">Behavior</option>
                        </select>
                    </div>
                    <div class="full-width"><label>Observation Details</label><textarea name="observation_details" placeholder="Write teacher feedback for parents..." rows="6" required></textarea></div>
                    <div class="full-width"><button type="submit" name="submit_observation" class="submit-observation-btn"><i class="fa-solid fa-paper-plane"></i> Submit Observation</button></div>
                </form>
            </div>
        </div>

        <div class="right-section">
            <div class="card">
                <div class="card-header"><h2>Today's Schedule</h2></div>
                <?php if ($today_schedule && mysqli_num_rows($today_schedule) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($today_schedule)): ?>
                        <div class="schedule-item">
                            <h4><?php echo date('h:i A', strtotime($row['session_time'])); ?></h4>
                            <p><?php echo htmlspecialchars($row['session_type']); ?> - <?php echo htmlspecialchars($row['student_name']); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="schedule-item" style="border-left-color: #cbd5e1;"><i class="fa-solid fa-comments"></i> No sessions scheduled today</div>
                <?php endif; ?>
            </div>

            <div class="card">
                <div class="card-header"><h2>Quick Actions</h2></div>
                <div class="schedule-item" style="border-left-color: #10b981; cursor: pointer;">
                    <p><i class="fa-solid fa-comments"></i> <strong>Send Message to Student</strong></p>
                </div>
                <p style="font-size:12px; color:#64748b; margin-top:10px;"><i class="fa-solid fa-envelope"></i> No recent notifications.</p>
            </div>

            <div class="logout-btn">
                <form action="logout.php" method="post"><button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button></form>
            </div>
        </div>
    </div>
</div>

<script>
function openTeacherImageBrowser() { document.getElementById('teacherAvatarFileSelector').click(); }

// =====================================================
// ASYNCHRONOUS AVATAR UPLOAD EVENT LISTENER
// =====================================================
document.getElementById('teacherAvatarFileSelector').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const formData = new FormData();
        formData.append('teacher_avatar_file', this.files[0]);

        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('teacherSidebarAvatar').src = data.url;
            } else {
                alert(data.error);
            }
        })
        .catch(error => {
            alert("An error occurred during file upload profiling.");
        });
    }
});

// =====================================================
// TOGGLE FLOATING POPUP BOX VIEW HANDLER (NEW)
// =====================================================
function toggleFloatingChatPopup() {
    const chatPopup = document.getElementById('chatPopupWindow');
    if (chatPopup.style.display === 'none' || chatPopup.style.display === '') {
        chatPopup.style.display = 'flex';
        const inputField = document.getElementById('aiSidebarInput');
        if (inputField) inputField.focus();
    } else {
        chatPopup.style.display = 'none';
    }
}

// =====================================================
// FLOATING WIDGET CORE COMMUNICATION AND CARRIAGE HANDLERS
// =====================================================
function handleSideAiKeyPress(event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        sendSideAiMessage();
    }
}

function sendSideAiMessage() {
    const inputField = document.getElementById('aiSidebarInput');
    const container = document.getElementById('aiSidebarChatContainer');
    const messageText = inputField.value.trim();

    if (messageText === '') return;

    // Append User message node
    const userMsgDiv = document.createElement('div');
    userMsgDiv.className = 'ai-side-msg ai-side-user';
    userMsgDiv.textContent = messageText;
    container.appendChild(userMsgDiv);

    // Clear input interface immediately
    inputField.value = '';
    container.scrollTop = container.scrollHeight;

    // Simulate backend asynchronous response framework
    setTimeout(() => {
        const botMsgDiv = document.createElement('div');
        botMsgDiv.className = 'ai-side-msg ai-side-bot';
        botMsgDiv.innerHTML = "I am processing your query regarding: <strong>" + escapeHtml(messageText) + "</strong>. For real-time updates, verify endpoint binding integrations or config setup frameworks.";
        container.appendChild(botMsgDiv);
        container.scrollTop = container.scrollHeight;
    }, 750);
}

function escapeHtml(text) {
    return text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
</script>
</body>
</html>