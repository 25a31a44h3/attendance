<?php
include 'config.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Get student details
$query = "SELECT * FROM students WHERE id = $student_id";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);

// Get attendance statistics
$stats_query = "SELECT 
                    COUNT(*) as total_days,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
                    SUM(CASE WHEN status = 'holiday' THEN 1 ELSE 0 END) as holiday_days
                FROM attendance 
                WHERE student_id = $student_id";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

$total_days = $stats['total_days'] ?: 0;
$present_days = $stats['present_days'] ?: 0;
$absent_days = $stats['absent_days'] ?: 0;
$holiday_days = $stats['holiday_days'] ?: 0;

// Get holidays
$holidays_query = "SELECT * FROM holidays WHERE year = 2026";
$holidays_result = mysqli_query($conn, $holidays_query);
$holidays = [];
while ($row = mysqli_fetch_assoc($holidays_result)) {
    $holidays[] = $row['holiday_date'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Pragati Engineering College</title>
    <style>
        /* Add your existing CSS here */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .header {
            background-color: #003366;
            color: white;
            padding: 1rem 2rem;
            text-align: center;
        }
        .nav {
            background-color: #1a4d8c;
            padding: 1rem;
            text-align: center;
        }
        .nav a {
            color: white;
            text-decoration: none;
            margin: 0 1.5rem;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }
        .nav a:hover {
            background-color: #ff9933;
        }
        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .welcome {
            color: #003366;
            margin-bottom: 1rem;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            float: right;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        /* Add more styles from your existing calendar CSS */
    </style>
</head>
<body>
    <div class="header">
        <h1>🏛️ PRAGATI ENGINEERING COLLEGE (Autonomous)</h1>
    </div>
    
    <div class="nav">
        <a href="homepage.html">Home</a>
        <a href="student-dashboard.php" class="active">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="container">
        <div class="profile-card">
            <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
            <h2 class="welcome">Welcome, <?php echo $student['full_name']; ?>! 👋</h2>
            
            <div style="margin-top: 2rem;">
                <h3>Your Details:</h3>
                <p><strong>Roll Number:</strong> <?php echo $student['roll_number']; ?></p>
                <p><strong>Department:</strong> <?php echo $student['department']; ?></p>
                <p><strong>Year:</strong> <?php echo $student['year']; ?></p>
                <p><strong>Section:</strong> <?php echo $student['section']; ?></p>
                <p><strong>Email:</strong> <?php echo $student['email']; ?></p>
                <p><strong>Phone:</strong> <?php echo $student['phone_number']; ?></p>
            </div>
            
            <div class="summary-cards" style="display: grid; grid-template-columns: repeat(3,1fr); gap:1rem; margin:2rem 0;">
                <div style="background:#f8f9fa; padding:1.5rem; border-radius:10px; text-align:center;">
                    <h3>Total Days</h3>
                    <div style="font-size:2.5rem; color:#003366;"><?php echo $total_days; ?></div>
                </div>
                <div style="background:#f8f9fa; padding:1.5rem; border-radius:10px; text-align:center;">
                    <h3>Present</h3>
                    <div style="font-size:2.5rem; color:#28a745;"><?php echo $present_days; ?></div>
                </div>
                <div style="background:#f8f9fa; padding:1.5rem; border-radius:10px; text-align:center;">
                    <h3>Absent</h3>
                    <div style="font-size:2.5rem; color:#dc3545;"><?php echo $absent_days; ?></div>
                </div>
            </div>
            
            <!-- Add your calendar HTML here with PHP integration -->
            <!-- Use the holidays array: <?php print_r($holidays); ?> -->
            
        </div>
    </div>
</body>
</html>