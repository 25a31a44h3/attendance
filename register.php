<?php
// Start output buffering to prevent header errors
ob_start();

// Include configuration
require_once 'config.php';

// Redirect if already logged in
if (isset($_SESSION['student_id'])) {
    header("Location: dashboard.php");
    exit();
}

$message = '';
$error = '';
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get and sanitize form data
    $form_data['full_name'] = trim(mysqli_real_escape_string($conn, $_POST['full_name'] ?? ''));
    $form_data['department'] = trim(mysqli_real_escape_string($conn, $_POST['department'] ?? ''));
    $form_data['year'] = trim(mysqli_real_escape_string($conn, $_POST['year'] ?? ''));
    $form_data['roll_number'] = trim(mysqli_real_escape_string($conn, $_POST['roll_number'] ?? ''));
    $form_data['phone_number'] = trim(mysqli_real_escape_string($conn, $_POST['phone_number'] ?? ''));
    $form_data['email'] = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
    $form_data['section'] = trim(mysqli_real_escape_string($conn, $_POST['section'] ?? ''));
    $password = $_POST['password'] ?? '';
    
    // Validation
    $errors = [];
    
    // Validate full name
    if (empty($form_data['full_name'])) {
        $errors[] = "Full name is required";
    } elseif (strlen($form_data['full_name']) < 3) {
        $errors[] = "Full name must be at least 3 characters";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $form_data['full_name'])) {
        $errors[] = "Full name can only contain letters and spaces";
    }
    
    // Validate department
    if (empty($form_data['department'])) {
        $errors[] = "Department is required";
    }
    
    // Validate year
    if (empty($form_data['year'])) {
        $errors[] = "Year is required";
    }
    
    // Validate roll number
    if (empty($form_data['roll_number'])) {
        $errors[] = "Roll number is required";
    } elseif (!preg_match("/^[A-Z0-9]+$/", $form_data['roll_number'])) {
        $errors[] = "Roll number can only contain uppercase letters and numbers";
    }
    
    // Validate email
    if (empty($form_data['email'])) {
        $errors[] = "Email is required";
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Validate phone (optional but must be valid if provided)
    if (!empty($form_data['phone_number']) && !preg_match("/^[0-9]{10}$/", $form_data['phone_number'])) {
        $errors[] = "Phone number must be 10 digits";
    }
    
    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // If no validation errors, proceed with database operations
    if (empty($errors)) {
        
        // Check if roll number or email already exists
        $check_query = "SELECT id FROM students WHERE roll_number = '{$form_data['roll_number']}' OR email = '{$form_data['email']}'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $existing = mysqli_fetch_assoc($check_result);
            $error = "Roll number or Email already exists!";
        } else {
            // Hash the password (more secure than MD5)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new student
            $insert_query = "INSERT INTO students (full_name, department, year, roll_number, phone_number, email, section, password) 
                            VALUES (
                                '{$form_data['full_name']}', 
                                '{$form_data['department']}', 
                                '{$form_data['year']}', 
                                '{$form_data['roll_number']}', 
                                " . (!empty($form_data['phone_number']) ? "'{$form_data['phone_number']}'" : "NULL") . ", 
                                '{$form_data['email']}', 
                                " . (!empty($form_data['section']) ? "'{$form_data['section']}'" : "NULL") . ", 
                                '$hashed_password'
                            )";
            
            if (mysqli_query($conn, $insert_query)) {
                $student_id = mysqli_insert_id($conn);
                
                // Set success message in session
                $_SESSION['success_message'] = "Registration successful! Please login with your credentials.";
                
                // Redirect to login page
                header("Location: login.php");
                exit();
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    } else {
        $error = implode("<br>", $errors);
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
    <title>Student Registration - Pragati Engineering College</title>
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
            padding: 2rem;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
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
        
        h2 {
            color: #003366;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2rem;
            border-bottom: 3px solid #ff9933;
            padding-bottom: 1rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
        }
        
        label i {
            color: #ff9933;
            margin-right: 0.5rem;
        }
        
        .required::after {
            content: " *";
            color: #ff0000;
            font-weight: bold;
        }
        
        input, select {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        input:focus, select:focus {
            border-color: #ff9933;
            outline: none;
            box-shadow: 0 0 0 3px rgba(255,153,51,0.1);
        }
        
        input.error, select.error {
            border-color: #dc3545;
        }
        
        .btn {
            background: #003366;
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            margin-top: 1rem;
            letter-spacing: 1px;
        }
        
        .btn:hover {
            background: #ff9933;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255,153,51,0.3);
        }
        
        .message {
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
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-left: 5px solid #28a745;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-left: 5px solid #dc3545;
        }
        
        .login-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e0e0e0;
        }
        
        .login-link a {
            color: #003366;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: color 0.3s;
        }
        
        .login-link a:hover {
            color: #ff9933;
            text-decoration: underline;
        }
        
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        
        @media (max-width: 768px) {
            .grid-2, .grid-3 {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .container {
                padding: 1.5rem;
            }
        }
        
        .info-text {
            font-size: 0.85rem;
            color: #666;
            margin-top: 0.3rem;
        }
        
        .password-strength {
            height: 5px;
            margin-top: 0.5rem;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .strength-weak { background: #dc3545; width: 33%; }
        .strength-medium { background: #ff9933; width: 66%; }
        .strength-strong { background: #28a745; width: 100%; }
        
        .home-link {
            position: absolute;
            top: 1rem;
            left: 1rem;
        }
        
        .home-link a {
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .home-link a:hover {
            background: rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>
    <div class="home-link">
        <a href="index.php">← Back to Home</a>
    </div>
    
    <div class="container">
        <h2>📝 STUDENT REGISTRATION</h2>
        
        <?php if ($message): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" id="registrationForm" onsubmit="return validateForm()">
            <div class="grid-2">
                <div class="form-group">
                    <label for="full_name" class="required">👤 Full Name</label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>"
                        placeholder="Enter your full name"
                        required
                        pattern="[A-Za-z\s]+"
                        title="Only letters and spaces allowed"
                    >
                    <div class="info-text">Enter your name as per college records</div>
                </div>
                
                <div class="form-group">
                    <label for="department" class="required">🏢 Department</label>
                    <select id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="Computer Science Engineering" <?php echo ($form_data['department'] ?? '') == 'Computer Science Engineering' ? 'selected' : ''; ?>>Computer Science Engineering</option>
                        <option value="Electronics Engineering" <?php echo ($form_data['department'] ?? '') == 'Electronics Engineering' ? 'selected' : ''; ?>>Electronics Engineering</option>
                        <option value="Electrical Engineering" <?php echo ($form_data['department'] ?? '') == 'Electrical Engineering' ? 'selected' : ''; ?>>Electrical Engineering</option>
                        <option value="Mechanical Engineering" <?php echo ($form_data['department'] ?? '') == 'Mechanical Engineering' ? 'selected' : ''; ?>>Mechanical Engineering</option>
                        <option value="Civil Engineering" <?php echo ($form_data['department'] ?? '') == 'Civil Engineering' ? 'selected' : ''; ?>>Civil Engineering</option>
                        <option value="Information Technology" <?php echo ($form_data['department'] ?? '') == 'Information Technology' ? 'selected' : ''; ?>>Information Technology</option>
                    </select>
                </div>
            </div>
            
            <div class="grid-3">
                <div class="form-group">
                    <label for="year" class="required">📅 Year</label>
                    <select id="year" name="year" required>
                        <option value="">Select Year</option>
                        <option value="1st Year" <?php echo ($form_data['year'] ?? '') == '1st Year' ? 'selected' : ''; ?>>1st Year</option>
                        <option value="2nd Year" <?php echo ($form_data['year'] ?? '') == '2nd Year' ? 'selected' : ''; ?>>2nd Year</option>
                        <option value="3rd Year" <?php echo ($form_data['year'] ?? '') == '3rd Year' ? 'selected' : ''; ?>>3rd Year</option>
                        <option value="4th Year" <?php echo ($form_data['year'] ?? '') == '4th Year' ? 'selected' : ''; ?>>4th Year</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="roll_number" class="required">🆔 Roll Number</label>
                    <input 
                        type="text" 
                        id="roll_number" 
                        name="roll_number" 
                        value="<?php echo htmlspecialchars($form_data['roll_number'] ?? ''); ?>"
                        placeholder="e.g., PEC2024001"
                        required
                        pattern="[A-Z0-9]+"
                        title="Only uppercase letters and numbers allowed"
                    >
                </div>
                
                <div class="form-group">
                    <label for="section">📌 Section</label>
                    <input 
                        type="text" 
                        id="section" 
                        name="section" 
                        value="<?php echo htmlspecialchars($form_data['section'] ?? ''); ?>"
                        placeholder="A/B/C"
                        maxlength="1"
                        pattern="[A-C]"
                        title="Section should be A, B, or C"
                    >
                </div>
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label for="phone_number">📞 Phone Number</label>
                    <input 
                        type="tel" 
                        id="phone_number" 
                        name="phone_number" 
                        value="<?php echo htmlspecialchars($form_data['phone_number'] ?? ''); ?>"
                        placeholder="9876543210"
                        pattern="[0-9]{10}"
                        title="Please enter a valid 10-digit phone number"
                    >
                </div>
                
                <div class="form-group">
                    <label for="email" class="required">📧 Email ID</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                        placeholder="your.name@pragati.edu.in"
                        required
                    >
                </div>
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label for="password" class="required">🔑 Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        minlength="6"
                        onkeyup="checkPasswordStrength(this.value)"
                    >
                    <div class="password-strength" id="passwordStrength"></div>
                    <div class="info-text">Minimum 6 characters</div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password" class="required">✓ Confirm Password</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        required
                        onkeyup="validatePasswordMatch()"
                    >
                    <div id="passwordMatch" class="info-text"></div>
                </div>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" id="terms" required>
                    I agree to the <a href="#" style="color:#ff9933;">Terms and Conditions</a> and <a href="#" style="color:#ff9933;">Privacy Policy</a>
                </label>
            </div>
            
            <button type="submit" class="btn" id="submitBtn">📝 COMPLETE REGISTRATION</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login here</a>
        </div>
    </div>
    
    <script>
        // Password strength checker
        function checkPasswordStrength(password) {
            const strengthDiv = document.getElementById('passwordStrength');
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[$@#&!]+/)) strength++;
            
            strengthDiv.className = 'password-strength';
            
            if (password.length === 0) {
                strengthDiv.style.width = '0';
            } else if (strength < 2) {
                strengthDiv.classList.add('strength-weak');
            } else if (strength < 4) {
                strengthDiv.classList.add('strength-medium');
            } else {
                strengthDiv.classList.add('strength-strong');
            }
        }
        
        // Validate password match
        function validatePasswordMatch() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            const matchDiv = document.getElementById('passwordMatch');
            
            if (confirm.length === 0) {
                matchDiv.innerHTML = '';
            } else if (password === confirm) {
                matchDiv.innerHTML = '✅ Passwords match';
                matchDiv.style.color = '#28a745';
            } else {
                matchDiv.innerHTML = '❌ Passwords do not match';
                matchDiv.style.color = '#dc3545';
            }
        }
        
        // Form validation
        function validateForm() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            const terms = document.getElementById('terms').checked;
            
            if (password !== confirm) {
                alert('Passwords do not match!');
                return false;
            }
            
            if (!terms) {
                alert('Please accept the Terms and Conditions');
                return false;
            }
            
            return true;
        }
        
        // Auto-format phone number
        document.getElementById('phone_number')?.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });
        
        // Auto-format roll number
        document.getElementById('roll_number')?.addEventListener('input', function(e) {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
        });
        
        // Auto-format name
        document.getElementById('full_name')?.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^A-Za-z\s]/g, '');
        });
    </script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>

<?php
// Include footer
include 'footer.php';
// End output buffering
ob_end_flush();
?>