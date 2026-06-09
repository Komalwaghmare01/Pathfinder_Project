<?php
session_start();
include("config.php");

if(!isset($_SESSION['parent_user']))
{
    header("location:parentlogin.php");
    exit();
}

$username = $_SESSION['parent_user'];

$sql = "SELECT *
        FROM teacher_observations
        WHERE parent_username = ?
        ORDER BY date_logged DESC";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "s", $username);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Teacher Observations</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

body{
    font-family:'Poppins',sans-serif;
    background:#f5f7fb;
    padding:40px;
}

.container{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

h1{
    margin-bottom:25px;
    color:#111827;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#eef2ff;
    color:#4f46e5;
    padding:16px;
    text-align:left;
}

table td{
    padding:18px 16px;
    border-bottom:1px solid #f1f5f9;
}

.tag{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    display:inline-block;
}

.academic{
    background:#dbeafe;
    color:#1d4ed8;
}

.behavior{
    background:#fce7f3;
    color:#be185d;
}

.focus{
    background:#dcfce7;
    color:#15803d;
}

.default{
    background:#f3f4f6;
    color:#374151;
}

.empty{
    text-align:center;
    padding:40px;
    color:#6b7280;
}

</style>

</head>

<body>

<div class="container">

<h1>
<i class="fa-solid fa-user-tie"></i>
Teacher Observations
</h1>

<table>

<thead>

<tr>
    <th>Student</th>
    <th>Teacher</th>
    <th>Category</th>
    <th>Observation</th>
    <th>Date</th>
</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
        $category = strtolower($row['category']);

        if(strpos($category,'academic') !== false)
        {
            $class = "academic";
        }
        elseif(strpos($category,'behavior') !== false)
        {
            $class = "behavior";
        }
        elseif(strpos($category,'focus') !== false)
        {
            $class = "focus";
        }
        else
        {
            $class = "default";
        }

?>

<tr>

<td>
    <strong>
        <?php echo htmlspecialchars($row['student_name']); ?>
    </strong>
    <br>
    <?php echo htmlspecialchars($row['student_grade']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['teacher_name']); ?>
    <br>
    <small>
        <?php echo htmlspecialchars($row['teacher_dept']); ?>
    </small>
</td>

<td>
    <span class="tag <?php echo $class; ?>">
        <?php echo htmlspecialchars($row['category']); ?>
    </span>
</td>

<td>
    <?php echo htmlspecialchars($row['observation_details']); ?>
</td>

<td>
    <?php echo date("d M Y", strtotime($row['date_logged'])); ?>
</td>

</tr>

<?php
    }
}
else
{
    echo "
    <tr>
        <td colspan='5' class='empty'>
            No teacher observations available.
        </td>
    </tr>
    ";
}
?>

</tbody>

</table>

</div>

</body>

</html>