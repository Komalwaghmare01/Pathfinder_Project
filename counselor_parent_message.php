<?php
session_start();
include("config.php"); // Ensure this contains: $con = mysqli_connect(...);

// Turn on error reporting temporarily to catch any silent database issues
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// ========================================
// LOGIN CHECK
// ========================================
if(!isset($_SESSION['counselor_name']))
{
    header("location:counselor_parent_messages.php");
    exit();
}
$counselor_name = $_SESSION['counselor_name'];

$success = "";
$error = "";

// ========================================
// SEND MESSAGE
// ========================================
if(isset($_POST['send_message']))
{
    $student_name = mysqli_real_escape_string($con, trim($_POST['student_name']));
    $parent_username = mysqli_real_escape_string($con, trim($_POST['parent_username']));
    $subject = mysqli_real_escape_string($con, trim($_POST['subject']));
    $message = mysqli_real_escape_string($con, trim($_POST['message']));

    try {
        // ========================================
        // MATCHING YOUR EXACT DATABASE SCHEMA
        // ========================================
        $insert = mysqli_query($con, "
            INSERT INTO counselor_parent_messages
            (
                student_name,
                parent_username,
                counselor_name,
                subject,
                message,
                status,
                sent_at,
                created_at
            )
            VALUES
            (
                '$student_name',
                '$parent_username',
                '$counselor_name',
                '$subject',
                '$message',
                'Unread',
                NOW(),
                NOW()
            )
        ");

        if($insert)
        {
            $success = "Message successfully sent to parent account: '$parent_username'!";
        }
    } 
    catch (mysqli_sql_exception $e) {
        $error = "Database Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Counselor Parent Messages</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
body{ background:#f4f7fc; padding:40px; }
.container{ max-width:800px; margin:auto; background:white; padding:35px; border-radius:20px; box-shadow:0 4px 20px rgba(0,0,0,0.08); }
h2{ margin-bottom:25px; color:#111827; display:flex; align-items:center; gap:10px; font-size:22px; }
.success{ background:#dcfce7; color:#166534; padding:14px; border-radius:10px; margin-bottom:20px; font-weight:600; }
.error{ background:#fee2e2; color:#991b1b; padding:14px; border-radius:10px; margin-bottom:20px; font-weight:600; white-space: pre-wrap; font-size: 14px; }
label{ display:block; margin-top:20px; margin-bottom:8px; font-weight:600; color:#374151; font-size:14px; }
input, textarea{ width:100%; padding:14px; border:1px solid #cbd5e1; border-radius:10px; font-size:15px; outline:none; }
input:focus, textarea:focus{ border-color: #4f46e5; }
textarea{ min-height:150px; resize:vertical; }
button{ margin-top:25px; background:#4f46e5; color:white; border:none; padding:14px 22px; border-radius:10px; cursor:pointer; font-size:15px; font-weight:600; display:inline-flex; align-items:center; gap:8px; }
button:hover{ background:#4338ca; }
.message-box{ margin-top:40px; border-top: 1px solid #e2e8f0; padding-top:30px; }
.message-card{ background:#f8fafc; padding:18px; border-radius:14px; margin-bottom:15px; border-left:5px solid #4f46e5; }
.message-card h4{ color:#111827; margin-bottom:6px; }
.message-card p{ color:#374151; margin-top:10px; line-height:1.6; font-size:14px; }
.message-meta{ font-size:13px; color:#6b7280; margin-top:8px; }
.status-badge { background: #e0e7ff; color: #4338ca; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
</style>
</head>
<body>

<div class="container">
    <h2><i class="fa-solid fa-paper-plane" style="color:#4f46e5;"></i> Send Message to Parent Dashboard</h2>

    <?php if($success != "") { ?><div class="success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?></div><?php } ?>
    <?php if($error != "") { ?><div class="error"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error; ?></div><?php } ?>

    <form method="POST">
        <label>Parent Username</label>
        <input type="text" name="parent_username" placeholder="e.g., ranbir singh" required>

        <label>Student Name</label>
        <input type="text" name="student_name" placeholder="e.g., komal waghmare" required>

        <label>Subject</label>
        <input type="text" name="subject" placeholder="Enter message subject" required>

        <label>Message</label>
        <textarea name="message" placeholder="Write message for parent..." required></textarea>

        <button type="submit" name="send_message">
            <i class="fa-solid fa-paper-plane"></i> Send Message
        </button>
    </form>

    <div class="message-box">
        <h2><i class="fa-solid fa-comments" style="color:#4f46e5;"></i> Recent Sent Logs</h2>
        <?php
        try {
            $messages = mysqli_query($con, "SELECT * FROM counselor_parent_messages ORDER BY id DESC LIMIT 5");
            if ($messages && mysqli_num_rows($messages) > 0) {
                while($msg = mysqli_fetch_assoc($messages)) {
                ?>
                <div class="message-card">
                    <h4><?php echo htmlspecialchars($msg['subject']); ?></h4>
                    <div class="message-meta">
                        Student: <b><?php echo htmlspecialchars($msg['student_name']); ?></b> | 
                        Parent Account: <b><?php echo htmlspecialchars($msg['parent_username']); ?></b> | 
                        Status: <span class="status-badge"><?php echo htmlspecialchars($msg['status']); ?></span>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                    <div style="font-size: 11px; color: #94a3b8; margin-top: 8px;">Sent at: <?php echo $msg['sent_at']; ?></div>
                </div>
                <?php 
                }
            } else {
                echo "<p style='color: #64748b; font-style: italic;'>No messages sent yet.</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: #ef4444;'>Error loading logs: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
</div>

</body>
</html>