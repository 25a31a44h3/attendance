<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pragati Engineering College - Home</title>
    <style>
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

        /* Header */
        .header {
            background-color: #003366;
            color: white;
            padding: 1rem 2rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .header h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Navigation */
        .nav {
            background-color: #1a4d8c;
            padding: 1rem;
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin: 0 0.5rem;
            font-size: 1.1rem;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .nav a:hover {
            background-color: #ff9933;
            transform: translateY(-2px);
        }

        .nav a.active {
            background-color: #ff9933;
        }

        .welcome-text {
            color: white;
            margin-left: auto;
            padding: 0.5rem 1rem;
            background: rgba(255,255,255,0.1);
            border-radius: 5px;
        }

        /* Main Content */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        /* Hero Section */
        .hero-section {
            text-align: center;
            color: white;
            padding: 3rem 1rem;
        }

        .college-name {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .tagline {
            font-size: 1.4rem;
            margin-bottom: 3rem;
            opacity: 0.95;
        }

        /* Purpose Card */
        .purpose-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2.5rem;
            margin: 2rem auto;
            max-width: 800px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .purpose-card h2 {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
            color: #ff9933;
        }

        .purpose-card p {
            font-size: 1.2rem;
            line-height: 1.8;
            margin-bottom: 2rem;
            color: white;
        }

        .purpose-card ul {
            text-align: left;
            color: white;
            margin-bottom: 2rem;
            padding-left: 2rem;
        }

        .purpose-card li {
            margin-bottom: 0.8rem;
            font-size: 1.1rem;
        }

        /* Click Here Button */
        .click-here-btn {
            background-color: #ff9933;
            color: #003366;
            border: none;
            padding: 1.2rem 4rem;
            font-size: 1.5rem;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(255,153,51,0.3);
            margin: 2rem 0;
            text-decoration: none;
            display: inline-block;
        }

        .click-here-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255,153,51,0.4);
            background-color: #ffaa4d;
        }

        /* Gallery Section */
        .gallery-title {
            text-align: center;
            color: white;
            font-size: 2.2rem;
            margin: 3rem 0 2rem;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 1rem;
        }

        .photo-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }

        .photo-card:hover {
            transform: translateY(-10px);
        }

        .photo-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .photo-card p {
            padding: 1rem;
            text-align: center;
            font-weight: 600;
            color: #003366;
            font-size: 1.1rem;
        }

        /* Footer */
        .footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: 3rem;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem;
            margin: 1rem auto;
            max-width: 800px;
            border-radius: 10px;
            text-align: center;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-name {
            color: #ff9933;
            font-weight: 600;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>🏛️ PRAGATI ENGINEERING COLLEGE (Autonomous)</h1>
        <p>Empowering Education Through Technology</p>
    </div>

    <!-- Navigation -->
    <div class="nav">
        <a href="index.php" class="active">Home</a>
        <?php if(isset($_SESSION['student_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="profile.php">My Profile</a>
            <div class="user-menu">
                <span class="user-name">Welcome, <?php echo $_SESSION['student_name']; ?>!</span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        <?php else: ?>
            <a href="login.php">Student Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Display Session Messages -->
        <?php if(isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo $_SESSION['success_message']; 
                unset($_SESSION['success_message']);
                ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php 
                echo $_SESSION['error_message']; 
                unset($_SESSION['error_message']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Hero Section -->
        <div class="hero-section">
            <h1 class="college-name">WELCOME TO PRAGATI</h1>
            <p class="tagline">Autonomous Institution | NBA Accredited | NAAC 'A' Grade</p>
            
            <!-- Purpose Card -->
            <div class="purpose-card">
                <h2>📋 ATTENDANCE MANAGEMENT SYSTEM</h2>
                <p>
                    Our digital attendance system is designed to streamline the process of tracking 
                    student attendance with accuracy and efficiency. This system serves multiple purposes:
                </p>
                <ul>
                    <li>✅ Real-time attendance tracking during lectures</li>
                    <li>✅ Digital record maintenance for academic analysis</li>
                    <li>✅ Instant notification to parents about attendance</li>
                    <li>✅ Generate monthly attendance reports</li>
                    <li>✅ Identify students with low attendance for counseling</li>
                    <li>✅ Visual representation through color-coded calendars</li>
                </ul>
                <p>
                    <strong>Click the button below to access your attendance dashboard</strong>
                </p>
                
                <!-- Click Here Button -->
                <?php if(isset($_SESSION['student_id'])): ?>
                    <a href="dashboard.php" class="click-here-btn">
                        ➡️ GO TO DASHBOARD
                    </a>
                <?php else: ?>
                    <a href="login.php" class="click-here-btn">
                        ➡️ CLICK HERE TO CONTINUE
                    </a>
                <?php endif; ?>
            </div>

            <!-- Gallery Section -->
            <h2 class="gallery-title">📸 CAMPUS & FACILITIES GALLERY</h2>
            
            <div class="photo-grid">
                <div class="photo-card">
                    <img src="https://images.pexels.com/photos/207691/pexels-photo-207691.jpeg?auto=compress&cs=tinysrgb&w=600" alt="College Building">
                    <p>🏛️ Main Academic Block</p>
                </div>
                <div class="photo-card">
                    <img src="https://images.pexels.com/photos/256455/pexels-photo-256455.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Library">
                    <p>📚 Central Library</p>
                </div>
                <div class="photo-card">
                    <img src="https://images.pexels.com/photos/159775/library-la-trobe-study-students-159775.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Students Studying">
                    <p>👨‍🎓 Students in Session</p>
                </div>
                <div class="photo-card">
                    <img src="https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Computer Lab">
                    <p>💻 Digital Attendance System</p>
                </div>
                <div class="photo-card">
                    <img src="https://images.pexels.com/photos/247819/pexels-photo-247819.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Campus">
                    <p>🌳 Green Campus</p>
                </div>
                <div class="photo-card">
                    <img src="https://images.pexels.com/photos/159740/library-la-trobe-study-students-159740.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Students">
                    <p>🎓 Student Success</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© 2026 Pragati Engineering College (Autonomous). All rights reserved.</p>
        <p>Attendance Management System | Track Your Progress</p>
    </div>
</body>
</html>