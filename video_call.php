<?php
// Start the session to read the logged-in user's details and role
session_start();

// 1. Fetch the logged-in user's name (fallback to 'Guest' if session isn't set)
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest';

// 2. Fetch the user's role to determine their correct dashboard fallback
$user_role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : 'student'; 

// 3. Dynamic Dashboard Redirect Logic
switch ($user_role) {
    case 'teacher':
        $dashboard_url = 'teacher.php';
        break;
    case 'parent':
        $dashboard_url = 'parent_dashboard.php';
        break;
    case 'counselor':
        $dashboard_url = 'counselor_dashboard.php';
        break;
    case 'student':
    default:
        $dashboard_url = 'studenthome.php';
        break;
}

// 4. Fetch or generate the room ID safely from the URL
$room_id = isset($_GET['room']) ? htmlspecialchars($_GET['room']) : 'default-room';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Call - Room <?php echo $room_id; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #202124;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between; /* Evenly spaces header, video, and controls */
            height: 100vh;
            margin: 0;
            padding: 20px 0; /* Keeps a small buffer top and bottom */
            box-sizing: border-box;
        }
        .header-section {
            text-align: center;
        }
        .user-greeting {
            font-size: 16px;
            color: #a0a0a0;
            margin-bottom: 5px;
        }
        .room-title {
            font-size: 22px;
            font-weight: bold;
            margin-top: 0;
            margin-bottom: 0;
        }
        .video-container {
            display: flex;
            gap: 20px;
            width: 95%; /* Increased from 90% to stretch wider */
            max-width: 1400px; /* Increased from 1000px for much wider desktop views */
            flex-grow: 1; /* Instructs container to eat up available height space */
            align-items: center;
            justify-content: center;
            max-height: 70vh; /* Prevents controls from being pushed off-screen */
        }
        video {
            width: 50%; /* Allows videos to share the width space properly */
            height: 100%;
            max-height: 100%;
            aspect-ratio: 16 / 9; /* Switched to industry standard 16:9 for modern layouts */
            background-color: #3c4043;
            border-radius: 12px;
            object-fit: cover; /* Crops stream beautifully to avoid empty black bars */
            transform: scaleX(-1); /* Mirrors the local camera */
        }
        #remoteVideo {
            transform: none; /* Remote user doesn't need mirror effect */
        }
        .controls {
            display: flex;
            gap: 16px;
            margin-top: 10px;
        }
        button {
            padding: 12px 24px;
            font-size: 15px;
            border: none;
            border-radius: 30px; /* Modern, rounded capsules for meeting buttons */
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.2s;
        }
        .mute-btn { 
            background-color: #3c4043; 
            color: white; 
        }
        .mute-btn:hover {
            background-color: #4f5357;
        }
        .end-btn { 
            background-color: #ea4335; 
            color: white; 
        }
        .end-btn:hover {
            background-color: #d93025;
        }
    </style>
</head>
<body>

    <div class="header-section">
        <div class="user-greeting">Logged in as: <strong><?php echo $username; ?> (<?php echo ucfirst($user_role); ?>)</strong></div>
        <div class="room-title">Room: <?php echo $room_id; ?></div>
    </div>

    <div class="video-container">
        <video id="localVideo" autoplay playsinline muted></video>
        <video id="remoteVideo" autoplay playsinline></video>
    </div>

    <div class="controls">
        <button class="mute-btn" id="toggleMic">Mute Mic</button>
        <button class="mute-btn" id="toggleCam">Turn Off Cam</button>
        <button class="end-btn" onclick="window.location.href='<?php echo $dashboard_url; ?>'">Leave Call</button>
    </div>

    <script>
        const localVideo = document.getElementById('localVideo');
        const remoteVideo = document.getElementById('remoteVideo');
        const toggleMic = document.getElementById('toggleMic');
        const toggleCam = document.getElementById('toggleCam');

        let localStream;

        async function startCall() {
            try {
                localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
                localVideo.srcObject = localStream;
            } catch (error) {
                console.error('Error accessing media devices.', error);
                alert('Could not access camera or microphone. Please check permissions in your browser address bar.');
            }
        }

        // Microphone control toggle
        toggleMic.addEventListener('click', () => {
            const audioTrack = localStream?.getAudioTracks()[0];
            if (audioTrack) {
                audioTrack.enabled = !audioTrack.enabled;
                toggleMic.textContent = audioTrack.enabled ? "Mute Mic" : "Unmute Mic";
                toggleMic.style.backgroundColor = audioTrack.enabled ? "#3c4043" : "#ba1a1a";
            }
        });

        // Camera control toggle
        toggleCam.addEventListener('click', () => {
            const videoTrack = localStream?.getVideoTracks()[0];
            if (videoTrack) {
                videoTrack.enabled = !videoTrack.enabled;
                toggleCam.textContent = videoTrack.enabled ? "Turn Off Cam" : "Turn On Cam";
                toggleCam.style.backgroundColor = videoTrack.enabled ? "#3c4043" : "#ba1a1a";
            }
        });

        // Initialize camera stream when the page loads
        startCall();
    </script>
</body>
</html>