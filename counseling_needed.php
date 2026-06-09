<?php
include("db.php");

// Fetching requests with the most recent ones first
$query = "SELECT * FROM counseling_requests ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if(!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counseling Management | Pathfinder Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --success: #10b981;
            --warning: #f59e0b;
            --bg: #f8fafc;
            --dark: #1e293b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background-color: var(--bg);
            color: var(--dark);
            padding: 40px;
        }

        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-flex h2 {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
        }

        .table-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            padding: 18px 20px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            font-weight: 700;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f8fafc; }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
        }

        .badge-pending { background: #fef3c7; color: #d97706; }
        .badge-scheduled { background: #d1fae5; color: #059669; }

        .btn-schedule {
            background: var(--primary);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-schedule:hover {
            background: #4f46e5;
        }

        .btn-back {
            background: white;
            color: var(--dark);
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid #e2e8f0;
        }

        .student-info b { display: block; }
        .student-info span { font-size: 12px; color: #64748b; }

        .empty-state {
            padding: 60px;
            text-align: center;
            color: #94a3b8;
        }
    </style>
</head>

<body>

<div class="admin-container">

    <div class="header-flex">
        <div>
            <h2>Counseling Requests</h2>
            <p style="color:#64748b;">Manage and schedule upcoming student sessions</p>
        </div>
        <a href="teacher.php" class="btn-back"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Student Details</th>
                    <th>Contact Info</th>
                    <th>Interest</th>
                    <th>Issue/Need</th>
                    <th>Preferred Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if(mysqli_num_rows($result) > 0) { ?>

                <?php while($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td class="student-info">
                            <b><?php echo $row['student_name']; ?></b>
                            <span>Class: <?php echo $row['class']; ?> | Age: <?php echo $row['age']; ?></span>
                        </td>

                        <td class="student-info">
                            <b><?php echo $row['phone']; ?></b>
                            <span><?php echo $row['email']; ?></span>
                        </td>

                        <td style="color:#6366f1;font-weight:600;">
                            <?php echo $row['interest']; ?>
                        </td>

                        <td style="max-width:200px;font-style:italic;color:#475569;">
                            "<?php echo substr($row['issue'], 0, 50) . '...'; ?>"
                        </td>

                        <td>
                            <b><?php echo date("M d, Y", strtotime($row['preferred_date'])); ?></b>
                        </td>

                        <!-- ✅ STATUS UPDATED -->
                        <td>

<?php 
$status = $row['status'];

if ($status == "Pending") { ?>

    <span class="badge badge-pending">
        Pending
    </span>

<?php } elseif ($status == "Scheduled") { ?>

    <span class="badge badge-scheduled">
        Scheduled
    </span>

<?php } elseif ($status == "Live") { ?>

    <span class="badge" style="background:#dbeafe;color:#2563eb;">
        Session Live
    </span>

<?php } elseif ($status == "Completed") { ?>

    <span class="badge" style="background:#dcfce7;color:#166534;">
        Completed
    </span>

<?php } else { ?>

    <span class="badge"><?php echo $status; ?></span>

<?php } ?>

</td>

                        <!-- ✅ ACTION UPDATED -->
                        <td>

                            <?php if($row['status'] == "Pending") { ?>

                                <a href="schedule_session.php?id=<?php echo $row['id']; ?>" class="btn-schedule">
                                    <i class="fa fa-calendar-plus"></i> Schedule
                                </a>

                            <?php } elseif($row['status'] == "Scheduled") { ?>

                                <a href="notify_student.php?id=<?php echo $row['id']; ?>" class="btn-schedule" style="background:#10b981;">
                                    <i class="fa fa-bell"></i> Notify Student
                                </a>

                                <br><br>

                                <a href="video_call.php?id=<?php echo $row['id']; ?>" class="btn-schedule" style="background:#f59e0b;">
                                    <i class="fa fa-video"></i> Join Session
                                </a>

                            <?php } else { ?>

                                <span style="color:green;font-weight:600;">
                                    Completed
                                </span>

                            <?php } ?>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fa-regular fa-folder-open"></i>
                            <p>No counseling requests found in the database.</p>
                        </div>
                    </td>
                </tr>

            <?php } ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>