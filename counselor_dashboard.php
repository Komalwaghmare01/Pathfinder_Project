<?php
session_start();
include('config.php');
mysqli_report(MYSQLI_REPORT_OFF);

$conn = isset($con) ? $con : ($conn ?? null);

if (!$conn) {
    die("Database connection failed. Secure your system's config.php file.");
}

// =====================================================
// HANDLE ASYNCHRONOUS AVATAR UPLOAD (AJAX Gateway)
// =====================================================
if (isset($_FILES['avatar_file'])) {
    header('Content-Type: application/json');
    $upload_dir = 'uploads/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        echo json_encode(['success' => false, 'error' => 'Invalid image format. Allowed: JPG, PNG, GIF']);
        exit;
    }
    
    $target_file = $upload_dir . 'counselor_active_profile.' . $file_extension;
    
    if (move_uploaded_file($_FILES['avatar_file']['tmp_name'], $target_file)) {
        $new_url = $target_file . '?v=' . time();
        $_SESSION['counselor_avatar_url'] = $new_url;
        echo json_encode(['success' => true, 'url' => $new_url]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to save file to server uploads directory.']);
    }
    exit;
}

// =====================================================
// COUNSELOR SESSION PROFILE DATA
// =====================================================
$counselor_id   = $_SESSION['counselor_id'] ?? 1;
$counselor_name = $_SESSION['counselor_name'] ?? 'Ranbir Kapoor';
$counselor_role = 'Lead Behavioral & Career Counselor';
$my_profile_photo = $_SESSION['counselor_avatar_url'] ?? 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=150'; 

function getMetrics($conn, $query) {
    try {
        $result = mysqli_query($conn, $query);
        if (!$result) return 0;
        $row = mysqli_fetch_assoc($result);
        return ($row && isset($row['total'])) ? (int)$row['total'] : 0;
    } catch (Exception $e) {
        return 0;
    }
}

// =====================================================
// COUNSELOR SPECIFIC KPIS & METRICS
// =====================================================
$active_cases        = getMetrics($conn, "SELECT COUNT(*) AS total FROM counseling_requests WHERE status = 'In Progress' OR status = 'Pending'");
$teacher_escalations = getMetrics($conn, "SELECT COUNT(*) AS total FROM counseling_needed WHERE status = 'Escalated'");
$parent_meetings     = getMetrics($conn, "SELECT COUNT(*) AS total FROM counseling_schedule WHERE session_type LIKE '%Parent%' AND session_date >= CURDATE()");
$pending_consents    = getMetrics($conn, "SELECT COUNT(*) AS total FROM career_forms WHERE status = 'Pending Review'");

// =====================================================
// 3-WAY TRIAGE: RECENT ACTIVE REQUISITIONS
// =====================================================
$triage_pipeline = false;
try {
    $triage_pipeline = mysqli_query($conn, "
        SELECT id, student_name, class, status, 'Teacher Flag' as source 
        FROM counseling_requests
        UNION ALL
        SELECT id, student_name, 'Grade 10' as class, status, 'Parent Request' as source
        FROM counseling_needed 
        LIMIT 5
    ");
} catch (Exception $e) {
    $triage_pipeline = false;
}

// =====================================================
// INTERACTIVE COMBINED SCHEDULE
// =====================================================
$unified_schedule = false;
try {
    $unified_schedule = mysqli_query($conn, "SELECT session_time, session_date, student_name, session_type FROM counseling_schedule WHERE session_date >= CURDATE() ORDER BY session_date ASC, session_time ASC LIMIT 4");
} catch (Exception $e) {
    $unified_schedule = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PathFinder | Executive Counselor Console</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f1f5f9; display: flex; min-height: 100vh; color: #1e293b; }
        
        .sidebar { width: 280px; background: linear-gradient(185deg, #090d16, #1e1b4b); color: white; padding: 25px 20px; position: fixed; height: 100vh; border-right: 1px solid rgba(255,255,255,0.05); }
        .logo { display: flex; align-items: center; gap: 12px; margin-bottom: 30px; padding-left: 10px; }
        .logo i { font-size: 30px; color: #818cf8; text-shadow: 0 0 15px rgba(129,140,248,0.4); }
        .logo h2 { font-size: 22px; font-weight: 700; letter-spacing: 0.5px; }
        
        .profile-card { background: rgba(255, 255, 255, 0.05); padding: 20px 15px; border-radius: 16px; text-align: center; margin-bottom: 30px; border: 1px solid rgba(255,255,255,0.08); position: relative; }
        .avatar-interactive-wrapper { position: relative; width: 85px; height: 85px; margin: 0 auto 12px auto; cursor: pointer; border-radius: 50%; }
        .avatar-interactive-wrapper img { width: 100%; height: 100%; border-radius: 50%; border: 3px solid #818cf8; object-fit: cover; box-shadow: 0 4px 14px rgba(0,0,0,0.3); transition: all 0.2s ease; }
        .avatar-interactive-wrapper:hover img { filter: brightness(0.7); transform: scale(1.02); }
        .avatar-interactive-wrapper::after { content: '\f030'; font-family: 'Font Awesome 6 Free'; font-weight: 900; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 16px; opacity: 0; transition: opacity 0.2s ease; pointer-events: none; }
        .avatar-interactive-wrapper:hover::after { opacity: 1; }
        .profile-card h3 { font-size: 16px; font-weight: 600; text-transform: capitalize; }
        .profile-card p { font-size: 12px; color: #94a3b8; margin-top: 2px; }
        
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu li a { text-decoration: none; color: #cbd5e1; display: flex; align-items: center; gap: 14px; padding: 14px 18px; border-radius: 12px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); font-size: 14px; font-weight: 500; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background: #4f46e5; color: white; transform: translateX(4px); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
        
        .main-content { margin-left: 280px; width: calc(100% - 280px); padding: 30px; }
        .top-bar { background: white; border-radius: 20px; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 20px rgba(15,23,42,0.03); margin-bottom: 30px; border: 1px solid rgba(226,232,240,0.8); }
        .top-bar h1 { color: #0f172a; font-size: 26px; font-weight: 700; }
        .top-bar p { color: #64748b; font-size: 13px; margin-top: 2px; }
        
        .quick-actions { display: flex; gap: 12px; align-items: center; }
        .action-btn { padding: 10px 18px; border-radius: 10px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: 0.2s; text-decoration: none; }
        .btn-primary { background: #4f46e5; color: white; }
        .btn-primary:hover { background: #4338ca; }
        .btn-secondary { background: #f1f5f9; color: #475569; }
        .btn-secondary:hover { background: #e2e8f0; }

        .top-profile-container { position: relative; width: 44px; height: 44px; margin-left: 10px; cursor: pointer; }
        .top-profile-preview { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 2px solid #4f46e5; box-shadow: 0 2px 8px rgba(79,70,229,0.2); transition: filter 0.2s; }
        .top-profile-container:hover .top-profile-preview { filter: brightness(0.8); }

        .metrics-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-bottom: 30px; }
        .metric-card { background: white; padding: 24px; border-radius: 20px; box-shadow: 0 4px 20px rgba(15,23,42,0.02); border: 1px solid rgba(226,232,240,0.8); position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; min-height: 140px; }
        .metric-card::after { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: #4f46e5; }
        .card-orange::after { background: #f59e0b; }
        .card-green::after { background: #10b981; }
        .card-cyan::after { background: #06b6d4; }
        
        .metric-meta { display: flex; justify-content: space-between; align-items: flex-start; }
        .metric-meta h4 { font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .metric-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; justify-content: center; align-items: center; font-size: 18px; }
        .bg-indigo { background: #eef2ff; color: #4f46e5; }
        .bg-orange { background: #fffbeb; color: #d97706; }
        .bg-green { background: #ecfdf5; color: #059669; }
        .bg-cyan { background: #ecfeff; color: #0891b2; }
        
        .metric-card h2 { font-size: 32px; font-weight: 700; color: #0f172a; margin-top: 10px; }
        .metric-card span { font-size: 12px; color: #94a3b8; margin-top: 4px; display: block; }

        .workspace-split { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
        .panel { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 20px rgba(15,23,42,0.02); border: 1px solid rgba(226,232,240,0.8); margin-bottom: 30px; }
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; }
        .panel-header h3 { font-size: 18px; font-weight: 700; color: #0f172a; }
        
        table { width: 100%; border-collapse: collapse; text-align: left; }
        table th { padding: 14px 16px; background: #f8fafc; color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #edf2f7; }
        table td { padding: 16px; font-size: 14px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        table tr:last-child td { border: none; }
        
        .badge { padding: 5px 12px; border-radius: 30px; font-size: 11px; font-weight: 600; display: inline-block; }
        .badge-teacher { background: #e0f2fe; color: #0369a1; }
        .badge-parent { background: #fef3c7; color: #b45309; }
        .badge-progress { background: #e0e7ff; color: #4338ca; }

        .action-link { text-decoration: none; color: #4f46e5; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px; transition: 0.2s; }
        .action-link:hover { color: #312e81; gap: 6px; }

        .timeline-container { display: flex; flex-direction: column; gap: 16px; }
        .timeline-card { padding: 16px; border-radius: 14px; background: #f8fafc; border-left: 4px solid #4f46e5; display: flex; justify-content: space-between; align-items: center; transition: 0.2s; }
        .timeline-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .timeline-meta h5 { font-size: 14px; font-weight: 600; color: #1e293b; }
        .timeline-meta p { font-size: 12px; color: #64748b; margin-top: 2px; }
        .time-tag { background: white; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; color: #4f46e5; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }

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
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.3);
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
            border: 1px solid rgba(226, 232, 240, 0.8);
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
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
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
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .ai-msg.user {
            background: #4f46e5;
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }

        .ai-input-area {
            padding: 15px;
            background: white;
            border-top: 1px solid rgba(226, 232, 240, 0.8);
            display: flex;
            gap: 10px;
        }

        .ai-input-area input {
            flex: 1;
            border: 1px solid rgba(226, 232, 240, 0.8);
            padding: 12px 16px;
            border-radius: 12px;
            outline: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .ai-input-area input:focus {
            border-color: #4f46e5;
        }

        .ai-send-btn {
            background: #eef2ff;
            color: #4f46e5;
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
            background: #4f46e5;
            color: white;
        }

        .ai-typing-indicator {
            align-self: flex-start;
            background: white;
            padding: 12px 16px;
            border-radius: 16px;
            border-bottom-left-radius: 4px;
            border: 1px solid rgba(226, 232, 240, 0.8);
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
            .ai-chat-window {
                width: calc(100vw - 40px);
                right: 20px;
            }
        }
    </style>
</head>
<body>

<input type="file" id="globalProfileUploader" accept="image/*" style="display: none;">

<div class="sidebar">
    <div class="logo">
        <i class="fa-solid fa-shield-heart"></i>
        <h2>PathFinder</h2>
    </div>
    <div class="profile-card">
        <div class="avatar-interactive-wrapper" onclick="triggerProfileUpload()">
            <img id="sidebarAvatarImg" src="<?php echo htmlspecialchars($my_profile_photo); ?>" alt="Counselor Profile Picture">
        </div>
        <h3><?php echo htmlspecialchars($counselor_name); ?></h3>
        <p><?php echo htmlspecialchars($counselor_role); ?></p>
    </div>
    <ul class="sidebar-menu">
        <li><a href="counseling_needed.php"><i class="fa-solid fa-folder-open"></i> Student Casefiles</a></li>
        <li><a href="view_full_assessment.php?id=1"><i class="fa-solid fa-chalkboard-user"></i> students assessment</a></li>
        <li><a href="parent_engagement.php"><i class="fa-solid fa-hands-holding-child"></i> Parent Engagement</a></li>
        <li><a href="teacher_attendance.php"><i class="fa-solid fa-calendar-check"></i> Master Schedule</a></li>
        <li><a href="video_call.php"><i class="fa-solid fa-brain"></i> PathFinder Meet</a></li>
        <li><a href="filled_forms.php"><i class="fa-solid fa-brain"></i> Analytics & Forms</a></li>
        <li><a href="quiz_records.php"><i class="fa-solid fa-brain"></i>Students Quiz</a></li>
        <li><a href="unified_chat.php"><i class="fa-solid fa-comments"></i> 3-Way Messages</a></li>
        <li><a href="feedback_requests.php"><i class="fa-solid fa-comments"></i> Feedback</a></li>
        <li><a href="counselor_profile.php" class="active"><i class="fa-solid fa-user-gear"></i> Profile</a></li>
        <li style="margin-top: 25px;"><a href="logout.php" style="background: rgba(239,68,68,0.1); color: #ef4444;"><i class="fa-solid fa-arrow-right-from-bracket"></i> End Session</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="top-bar">
        <div>
            <h1>Counselor Workspace</h1>
            <p>Cross-role coordination: Student Performance, Teacher Referrals, and Parental Authorization tracking.</p>
        </div>
        <div class="quick-actions">
            <a href="schedule_session.php?id=8" class="action-btn btn-secondary"><i class="fa-solid fa-plus"></i> Schedule Session</a>
            <a href="notifications.php" class="action-btn btn-primary"><i class="fa-solid fa-bullhorn"></i>Notification</a>
            <div class="top-profile-container" onclick="triggerProfileUpload()">
                <img id="topNavbarAvatarImg" src="<?php echo htmlspecialchars($my_profile_photo); ?>" class="top-profile-preview" alt="Public Account Preview Photo">
            </div>
        </div>
    </div>

    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-meta">
                <h4>Active Cases</h4>
                <div class="metric-icon bg-indigo"><i class="fa-solid fa-user-graduate"></i></div>
            </div>
            <h2><?php echo $active_cases; ?></h2>
            <span>Ongoing Student Sessions</span>
        </div>
        <div class="metric-card card-orange">
            <div class="metric-meta">
                <h4>Teacher Flagged</h4>
                <div class="metric-icon bg-orange"><i class="fa-solid fa-chalkboard-user"></i></div>
            </div>
            <h2><?php echo $teacher_escalations; ?></h2>
            <span>Immediate Attention Urged</span>
        </div>
        <div class="metric-card card-green">
            <div class="metric-meta">
                <h4>Parent Dialogues</h4>
                <div class="metric-icon bg-green"><i class="fa-solid fa-people-roof"></i></div>
            </div>
            <h2><?php echo $parent_meetings; ?></h2>
            <span>Booked Consultations This Week</span>
        </div>
        <div class="metric-card card-cyan">
            <div class="metric-meta">
                <h4>Pending Consents</h4>
                <div class="metric-icon bg-cyan"><i class="fa-solid fa-file-signature"></i></div>
            </div>
            <h2><?php echo $pending_consents; ?></h2>
            <span>Career Forms Awaiting Validation</span>
        </div>
    </div>

    <div class="workspace-split">
        <div class="left-section">
            <div class="panel">
                <div class="panel-header">
                    <h3>Integrated Case Triage Pipeline</h3>
                    <span style="font-size: 12px; color: #64748b; font-weight: 500;">Consolidated Incoming Streams</span>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Student Context</th>
                                <th>Channel Source</th>
                                <th>Triage Status</th>
                                <th>Action Space</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($triage_pipeline && mysqli_num_rows($triage_pipeline) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($triage_pipeline)): ?>
                                    <tr>
                                        <td>
                                            <strong style="color: #0f172a; text-transform: capitalize;"><?php echo htmlspecialchars($row['student_name']); ?></strong>
                                            <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Class: <?php echo htmlspecialchars($row['class']); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $row['source'] === 'Teacher Flag' ? 'badge-teacher' : 'badge-parent'; ?>">
                                                <i class="fa-solid <?php echo $row['source'] === 'Teacher Flag' ? 'fa-apple-whole' : 'fa-house-chimney-user'; ?>" style="margin-right: 4px;"></i>
                                                <?php echo htmlspecialchars($row['source']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-progress">
                                                <span style="width:6px; height:6px; background:#4f46e5; border-radius:50%; display:inline-block; margin-right:5px;"></span>
                                                <?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="view_full_assessment.php?id=<?php echo $row['id']; ?>" class="action-link">
                                                Review Case <i class="fa-solid fa-chevron-right"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" style="text-align: center; color: #94a3b8; padding: 30px;">No incoming data items found inside current system streams.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h3>Case Progression Distribution Trend</h3>
                </div>
                <div style="position: relative; height:260px; width:100%;">
                    <canvas id="counselingLoadTrends"></canvas>
                </div>
            </div>
        </div>

        <div class="right-section">
            <div class="panel">
                <div class="panel-header">
                    <h3>Today's Engagements</h3>
                </div>
                <div class="timeline-container">
                    <?php if ($unified_schedule && mysqli_num_rows($unified_schedule) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($unified_schedule)): ?>
                            <div class="timeline-card">
                                <div class="timeline-meta">
                                    <h5><?php echo htmlspecialchars($row['student_name']); ?></h5>
                                    <p><?php echo htmlspecialchars($row['session_type']); ?></p>
                                </div>
                                <div class="time-tag">
                                    <?php echo date('h:i A', strtotime($row['session_time'])); ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="color: #94a3b8; font-size: 13px; text-align: center; padding: 20px 0;">Clear operational horizon for today.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="panel" style="background: linear-gradient(135deg, #1e1b4b, #312e81); color: white; border: none;">
                <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Direct Gateway Intercom</h4>
                <p style="font-size: 12px; color: #cbd5e1; margin-bottom: 18px;">Initiate direct communication channels across user roles instantly.</p>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="chat.php?role=teacher" style="display:flex; align-items:center; gap:12px; background:rgba(255,255,255,0.07); color:white; text-decoration:none; padding:12px; border-radius:10px; font-size:13px; font-weight:500; border: 1px solid rgba(255,255,255,0.05);">
                        <i class="fa-solid fa-user-tie" style="color:#818cf8; width:16px;"></i> Contact Escalating Teacher
                    </a>
                    <a href="chat.php?role=parent" style="display:flex; align-items:center; gap:12px; background:rgba(255,255,255,0.07); color:white; text-decoration:none; padding:12px; border-radius:10px; font-size:13px; font-weight:500; border: 1px solid rgba(255,255,255,0.05);">
                        <i class="fa-solid fa-people-roof" style="color:#34d399; width:16px;"></i> Request Parent Authorization
                    </a>
                    <a href="chat.php?role=student" style="display:flex; align-items:center; gap:12px; background:rgba(255,255,255,0.07); color:white; text-decoration:none; padding:12px; border-radius:10px; font-size:13px; font-weight:500; border: 1px solid rgba(255,255,255,0.05);">
                        <i class="fa-solid fa-graduation-cap" style="color:#38bdf8; width:16px;"></i> Direct Check-In with Student
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================
     PATHFINDER AI FLOATING WIDGET HTML TREE
========================================= -->
<div class="ai-widget-container">
    
    <div class="ai-chat-window" id="aiChatWindow">
        <div class="ai-header">
            <i class="fa-solid fa-robot"></i>
            <div class="ai-header-info">
                <h3>Pathfinder AI</h3>
                <p>Online • Counselor Strategy Assistant</p>
            </div>
        </div>
        
        <div class="ai-messages" id="aiMessageContainer">
            <div class="ai-msg bot">
                Hello Advisor! I am your Pathfinder Counselor Assistant. How can I assist you with analyzing student progress, reviewing escalations, or checking caseload analytics today?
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
function triggerProfileUpload() {
    document.getElementById('globalProfileUploader').click();
}

document.getElementById('globalProfileUploader').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const formData = new FormData();
        formData.append('avatar_file', this.files[0]);

        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('sidebarAvatarImg').src = data.url;
                document.getElementById('topNavbarAvatarImg').src = data.url;
            } else {
                alert('Upload failed: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error during secure file asset submission:', error);
            alert('An upload error occurred.');
        });
    }
});

const analyticsCanvas = document.getElementById('counselingLoadTrends');
if (analyticsCanvas) {
    new Chart(analyticsCanvas, {
        type: 'bar',
        data: {
            labels: ['Career Forms', 'Teacher Flags', 'Parent Syncs', 'Behavioral Logs', 'Resolved Cases'],
            datasets: [{
                label: 'Volume Matrix',
                data: [<?php echo $pending_consents; ?>, <?php echo $teacher_escalations; ?>, <?php echo $parent_meetings; ?>, 14, 28],
                backgroundColor: [
                    'rgba(79, 70, 229, 0.85)',
                    'rgba(245, 158, 11, 0.85)',
                    'rgba(16, 185, 129, 0.85)',
                    'rgba(6, 182, 212, 0.85)',
                    'rgba(100, 116, 139, 0.85)'
                ],
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 28
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: { family: 'Poppins', size: 11 } } },
                y: { beginAtZero: true, grid: { borderDash: [5, 5] }, ticks: { font: { family: 'Poppins', size: 11 } } }
            }
        }
    });
}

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
    
    // SET TO COUNSELOR ROLE: Instructs endpoint to invoke counselor processing pipeline
    formData.append('role', 'counselor'); 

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