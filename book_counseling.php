<?php
include("db.php");

if(isset($_POST['submit'])) {
    $student_name   = mysqli_real_escape_string($conn, $_POST['student_name']);
    $age            = mysqli_real_escape_string($conn, $_POST['age']);
    $class          = mysqli_real_escape_string($conn, $_POST['class']);
    $phone          = mysqli_real_escape_string($conn, $_POST['phone']);
    $email          = mysqli_real_escape_string($conn, $_POST['email']);
    $interest       = mysqli_real_escape_string($conn, $_POST['interest']);
    $issue          = mysqli_real_escape_string($conn, $_POST['issue']);
    $preferred_date = mysqli_real_escape_string($conn, $_POST['preferred_date']);

    $query = "INSERT INTO counseling_requests 
              (student_name, age, class, phone, email, interest, issue, preferred_date, status)
              VALUES 
              ('$student_name','$age','$class','$phone','$email','$interest','$issue','$preferred_date','Pending')";

    $result = mysqli_query($conn, $query);

    if($result) {
        echo "<script>alert('Session Booked Successfully'); window.location='studenthome.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Counseling | Pathfinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background: #fff; padding: 40px; border-radius: 20px; width: 100%; max-width: 600px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; }
        .btn { width: 100%; padding: 15px; border: none; border-radius: 10px; background: #1e3c72; color: white; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn:hover { background: #2a5298; transform: translateY(-2px); }
    </style>
</head>
<body>
<div class="container">
    <h2 style="text-align:center; margin-bottom:20px;">Book Counseling Session</h2>
    <form method="POST">
        <div class="form-group"><label>Student Name</label><input type="text" name="student_name" required></div>
        <div style="display:flex; gap:15px;">
            <div class="form-group" style="flex:1;"><label>Age</label><input type="number" name="age" required></div>
            <div class="form-group" style="flex:1;"><label>Class</label><input type="text" name="class" required></div>
        </div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group">
            <label>Select Interest</label>
            <select name="interest" required>
                <option value="">-- Select --</option>
                <option>Engineering</option><option>Medical</option><option>Arts</option><option>Defence</option>
            </select>
        </div>
        <div class="form-group"><label>Requirements</label><textarea name="issue" required></textarea></div>
        <div class="form-group"><label>Preferred Date</label><input type="date" name="preferred_date" required></div>
        <button type="submit" name="submit" class="btn">Confirm Booking</button>
    </form>
</div>
</body>
</html>