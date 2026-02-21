<?php
// Start output buffering to prevent header errors
ob_start();

// Include configuration
require_once 'config.php';

// Redirect if already logged in
if (isset($_SESSION['student_id'])) {
    header("Location: student-details.php");
    exit();
}

$error = '';
$success_message = '';

// Check for session messages
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

// Process login form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data
    $department = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
    $year = mysqli_real_escape_string($conn, $_POST['year'] ?? '');
    $roll_number = mysqli_real_escape_string($conn, $_POST['roll_number'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validate inputs
    if (empty($department) || empty($year) || empty($roll_number) || empty($password)) {
        $error = "All fields are required!";
    } else {
        // Get user from database
        $query = "SELECT * FROM students WHERE roll_number = '$roll_number'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $student = mysqli_fetch_assoc($result);
            
            // Verify password (supports both MD5 legacy and password_hash)
            if (password_verify($password, $student['password']) || md5($password) == $student['password']) {
                
                // If old MD5 hash is used, update to new hash
                if (md5($password) == $student['password'] && !password_verify($password, $student['password'])) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $update_query = "UPDATE students SET password = '$new_hash' WHERE id = " . $student['id'];
                    mysqli_query($conn, $update_query);
                }
                
                // Set session variables
                $_SESSION['student_id'] = $student['id'];
                $_SESSION['student_name'] = $student['full_name'];
                $_SESSION['roll_number'] = $student['roll_number'];
                $_SESSION['department'] = $student['department'];
                $_SESSION['year'] = $student['year'];
                $_SESSION['login_time'] = time();
                
                // Redirect to details page
                header("Location: student-details.php");
                exit();
            } else {
                $error = "Invalid roll number or password!";
            }
        } else {
            $error = "Roll number not found!";
        }
    }
}

// Include header
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - Pragati Engineering College</title>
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
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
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
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin: 0 1.5rem;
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

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
            display: flex;
            justify-content: center;
        }

        /* Login Box */
        .login-box {
            max-width: 550px;
            width: 100%;
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h2 {
            color: #003366;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: #666;
            font-size: 1.1rem;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 10px;
            text-align: center;
            font-weight: 500;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-left: 5px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-left: 5px solid #dc3545;
        }

        /* Instruction Box */
        .instruction-box {
            background: #e8f0fe;
            border-left: 5px solid #003366;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .instruction-box h3 {
            color: #003366;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.3rem;
        }

        .instruction-box ul {
            padding-left: 1.5rem;
            color: #444;
            line-height: 1.8;
        }

        .instruction-box li {
            margin-bottom: 0.8rem;
            font-size: 1rem;
        }

        .instruction-box i {
            color: #28a745;
            margin-right: 0.5rem;
        }

        /* Login Form */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-weight: 600;
            color: #333;
            font-size: 1rem;
        }

        .form-group label i {
            color: #ff9933;
            margin-right: 0.5rem;
        }

        .form-group select,
        .form-group input {
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group select:focus,
        .form-group input:focus {
            border-color: #ff9933;
            outline: none;
            box-shadow: 0 0 0 3px rgba(255,153,51,0.2);
        }

        .form-group select {
            background-color: white;
            cursor: pointer;
        }

        /* Login Button */
        .login-btn {
            background-color: #003366;
            color: white;
            border: none;
            padding: 1.2rem;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
            letter-spacing: 1px;
        }

        .login-btn:hover {
            background-color: #ff9933;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255,153,51,0.3);
        }

        /* Demo Credentials */
        .demo-box {
            margin-top: 2rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            text-align: center;
            border: 1px dashed #003366;
        }

        .demo-box h4 {
            color: #003366;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .demo-box p {
            color: #666;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .demo-box strong {
            color: #ff9933;
            font-size: 1.1rem;
        }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
        }

        .register-link a {
            color: #003366;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .register-link a:hover {
            color: #ff9933;
            text-decoration: underline;
        }

        /* Footer */
        .footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: 3rem;
        }

        /* Password field */
        .password-input {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        .toggle-password:hover {
            color: #ff9933;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-box {
                padding: 1.5rem;
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>🏛️ PRAGATI ENGINEERING COLLEGE (Autonomous)</h1>
        <p>Attendance Management System</p>
    </div>

    <!-- Navigation -->
    <div class="nav">
        <a href="index.php">Home</a>
        <a href="login.php" class="active">Student Login</a>
        <a href="register.php">Register</a>
    </div>

    <!-- Main Container -->
    <div class="container">
        <div class="login-box">
            <div class="login-header">
                <h2>🔐 STUDENT LOGIN</h2>
                <p>Access your attendance dashboard</p>
            </div>

            <!-- Success Message -->
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <!-- Error Message -->
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Instructions -->
            <div class="instruction-box">
                <h3>
                    <i class="fas fa-info-circle"></i> IMPORTANT INSTRUCTIONS
                </h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> Enter your registered roll number</li>
                    <li><i class="fas fa-check-circle"></i> Use the password you set during registration</li>
                    <li><i class="fas fa-check-circle"></i> After login, you can view complete attendance record</li>
                    <li><i class="fas fa-check-circle"></i> Check month-wise attendance with color codes</li>
                    <li><i class="fas fa-check-circle"></i> Green = Present, Red = Absent, Blue = Holiday</li>
                    <li><i class="fas fa-check-circle"></i> Contact admin if you face any login issues</li>
                </ul>
            </div>

            <!-- Login Form -->
            <form class="login-form" method="POST" action="" id="loginForm">
                <div class="form-group">
                    <label for="department">
                        <i class="fas fa-building"></i> Department
                    </label>
                    <select id="department" name="department" required>
                        <option value="">-- Select Department --</option>
                        <option value="Computer Science Engineering">Computer Science & Engineering (CSE)</option>
                        <option value="Electronics Engineering">Electronics & Communication (ECE)</option>
                        <option value="Electrical Engineering">Electrical Engineering (EEE)</option>
                        <option value="Mechanical Engineering">Mechanical Engineering (MECH)</option>
                        <option value="Civil Engineering">Civil Engineering (CIVIL)</option>
                        <option value="Information Technology">Information Technology (IT)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="year">
                        <i class="fas fa-calendar-alt"></i> Year
                    </label>
                    <select id="year" name="year" required>
                        <option value="">-- Select Year --</option>
                        <option value="1st Year">1st Year (2025-2026)</option>
                        <option value="2nd Year">2nd Year (2024-2025)</option>
                        <option value="3rd Year">3rd Year (2023-2024)</option>
                        <option value="4th Year">4th Year (2022-2023)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="rollNumber">
                        <i class="fas fa-id-card"></i> Roll Number
                    </label>
                    <input 
                        type="text" 
                        id="rollNumber" 
                        name="roll_number" 
                        placeholder="Enter your roll number (e.g., PEC2024001)"
                        value="<?php echo isset($_POST['roll_number']) ? htmlspecialchars($_POST['roll_number']) : ''; ?>"
                        required
                        pattern="[A-Z0-9]+"
                        title="Only uppercase letters and numbers allowed"
                    >
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div style="position: relative;">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Enter your password"
                            required
                            minlength="6"
                        >
                        <i class="fas fa-eye toggle-password" onclick="togglePasswordVisibility()" id="togglePassword"></i>
                    </div>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> LOGIN TO DASHBOARD
                </button>
            </form>

            <!-- Register Link -->
            <div class="register-link">
                <a href="register.php"><i class="fas fa-user-plus"></i> New student? Register here</a>
            </div>

            <!-- Demo Credentials -->
            <div class="demo-box">
                <h4><i class="fas fa-flask"></i> Demo Credentials</h4>
                <p><strong>Roll Number:</strong> PEC2024001</p>
                <p><strong>Password:</strong> password123</p>
                <p style="font-size: 0.9rem; margin-top: 0.5rem; color: #666;">
                    <i class="fas fa-info-circle"></i> Use these credentials for testing
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© 2026 Pragati Engineering College (Autonomous). All rights reserved.</p>
        <p style="margin-top: 0.5rem; font-size: 0.9rem;">
            <i class="fas fa-envelope"></i> attendance@pragati.edu.in | 
            <i class="fas fa-phone"></i> +91 1234567890
        </p>
    </div>

    <script>
        // Toggle password visibility
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePassword');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Auto-format roll number to uppercase
        document.getElementById('rollNumber')?.addEventListener('input', function(e) {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
        });

        // Form validation
        document.getElementById('loginForm')?.addEventListener('submit', function(e) {
            const rollNumber = document.getElementById('rollNumber').value;
            const password = document.getElementById('password').value;
            
            if (rollNumber.length < 5) {
                e.preventDefault();
                alert('Please enter a valid roll number');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long');
                return false;
            }
            
            return true;
        });

        // Add loading state to button
        document.querySelector('.login-btn')?.addEventListener('click', function(e) {
            const form = document.getElementById('loginForm');
            if (form.checkValidity()) {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> LOGGING IN...';
                this.disabled = true;
                form.submit();
            }
        });
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>

<?php
// Include footer
include 'footer.php';
ob_end_flush();
?>