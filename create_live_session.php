<?php
session_start();
include('config.php');
header('Content-Type: application/json');

/* Fallback connection handler assignment */
if (!isset($conn)) {
    $conn = isset($con) ? $con : null;
}

/* Default Response */
$response = [
    "has_notification" => false,
    "topic" => "",
    "scheduled_time" => ""
];

/* System Health Check */
if (!$conn) {
    echo json_encode([
        'has_notification' => false,
        'error' => 'Database connection missing'
    ]);
    exit();
}

/* |--------------------------------------------------------------------------
| TIMEZONE AGNOSTIC QUERY
| Pulls any active broadcast alarm scheduled for now or earlier.
|-------------------------------------------------------------------------- */
$current_time = date('Y-m-d H:i:s');

$query = "SELECT id, topic, execution_time, status
          FROM broadcast_alarms
          WHERE status = 'active'
            AND execution_time <= '$current_time'
          ORDER BY execution_time DESC
          LIMIT 1";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {

    $alarm = mysqli_fetch_assoc($result);

    echo json_encode([
        'has_notification' => true,
        'session' => [
            'id' => $alarm['id'],
            'topic' => $alarm['topic'],
            'scheduled_time' => $alarm['execution_time'],
            'status' => $alarm['status']
        ]
    ]);

} else {

    echo json_encode([
        'has_notification' => false
    ]);
}
?>