<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Parent Dashboard</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: #eef2f6;
        color: #1d1d1d;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 50px auto;
    }

    h1 {
        text-align: center;
        margin-bottom: 40px;
        font-size: 34px;
        color: #1b3b5f; /* Professional Navy Blue */
        font-weight: 700;
    }

    /* GRID 2x2 */
    .grid-box {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }

    .card {
        background: linear-gradient(135deg, #1b3b5f, #0f6a73); /* Navy to Teal */
        padding: 25px;
        border-radius: 14px;
        text-align: center;
        color: white;
        box-shadow: 0 5px 18px rgba(0, 0, 0, 0.2);
        transition: 0.3s ease;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
    }

    .card h3 {
        margin-bottom: 15px;
        font-size: 20px;
        font-weight: 600;
    }

    .card button {
        padding: 12px 25px;
        background: #ffffff;
        color: #1b3b5f;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.3s;
    }

    .card button:hover {
        background: #dbe9f2;
        transform: scale(1.05);
    }

    /* Logout Button */
    .logout-btn {
        text-align: center;
        margin-top: 40px;
    }

    .logout-btn button {
        background: #e74c3c;
        padding: 12px 30px;
        color: white;
        font-size: 17px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .logout-btn button:hover {
        background: #c0392b;
        transform: scale(1.05);
    }

    @media(max-width: 768px) {
        .grid-box {
            grid-template-columns: 1fr;
        }
    }
</style>

</head>
<body>

<div class="container">
    <h1>Parent Dashboard</h1>

    <div class="grid-box">

        <div class="card">
            <h3>Child’s Submitted Career Form</h3>
            <a href="child_form.php">
                <button>View Form</button>
            </a>
        </div>

        <div class="card">
            <h3>Counseling Needed Status</h3>
            <a href="counseling_status.php">
                <button>Check Status</button>
            </a>
        </div>

        <div class="card">
            <h3>Session Details</h3>
            <a href="session_details.php">
                <button>View Sessions</button>
            </a>
        </div>

        <div class="card">
            <h3>Counselor Messages</h3>
            <a href="counselor_messages.php">
                <button>Read Messages</button>
            </a>
        </div>

        <div class="card">
            <h3>Reports</h3>
            <a href="reports.php">
                <button>View Reports</button>
            </a>
        </div>

        <div class="card">
            <h3>Provide Background Information</h3>
            <a href="background_form.php">
                <button>Fill Form</button>
            </a>
        </div>

    </div>

    <!-- LOGOUT -->
    <div class="logout-btn">
        <form action="logout.php">
            <button type="submit">Logout</button>
        </form>
    </div>

</div>

</body>
</html>
