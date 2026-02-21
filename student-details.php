<?php
// Start output buffering to prevent header errors
ob_start();

// Include configuration
require_once 'config.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    $_SESSION['error_message'] = "Please login to access your details.";
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Get student details from database
$query = "SELECT * FROM students WHERE id = $student_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    // Student not found
    session_destroy();
    header("Location: login.php");
    exit();
}

$student = mysqli_fetch_assoc($result);

// Get attendance statistics
$stats_query = "SELECT 
                    COUNT(*) as total_days,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days
                FROM attendance 
                WHERE student_id = $student_id";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

$total_days = $stats['total_days'] ?: 0;
$present_days = $stats['present_days'] ?: 0;
$absent_days = $stats['absent_days'] ?: 0;

// Get holidays from database
$holidays_query = "SELECT holiday_date FROM holidays WHERE year = 2026";
$holidays_result = mysqli_query($conn, $holidays_query);
$holidays = [];
while ($row = mysqli_fetch_assoc($holidays_result)) {
    $holidays[] = $row['holiday_date'];
}

// Get actual attendance data
$attendance_query = "SELECT attendance_date, status FROM attendance WHERE student_id = $student_id";
$attendance_result = mysqli_query($conn, $attendance_query);
$attendance_data = [];
while ($row = mysqli_fetch_assoc($attendance_result)) {
    $attendance_data[$row['attendance_date']] = $row['status'];
}

// Include header
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details - Pragati Engineering College</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1e4b8c 0%, #2a6bb0 100%);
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

        .user-info {
            color: white;
            display: inline-block;
            margin-left: 2rem;
            padding: 0.5rem 1rem;
            background: rgba(255,255,255,0.1);
            border-radius: 5px;
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        /* Student Profile Card */
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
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

        .profile-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #ff9933;
        }

        .profile-header h2 {
            color: #003366;
            font-size: 2rem;
        }

        .profile-header i {
            font-size: 2.5rem;
            color: #ff9933;
        }

        /* Details Grid */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .detail-item {
            background: #f0f7ff;
            padding: 1.2rem;
            border-radius: 10px;
            border-left: 5px solid #003366;
        }

        .detail-item label {
            display: block;
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .detail-item span {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }

        /* Attendance Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .summary-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
        }

        .summary-card.working { border-top: 5px solid #003366; }
        .summary-card.present { border-top: 5px solid #28a745; }
        .summary-card.absent { border-top: 5px solid #dc3545; }

        .summary-card h3 {
            color: #666;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .summary-card .number {
            font-size: 2.5rem;
            font-weight: 800;
        }

        .working .number { color: #003366; }
        .present .number { color: #28a745; }
        .absent .number { color: #dc3545; }

        /* Attendance Percentage */
        .percentage-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            margin: 2rem 0;
        }

        .percentage-card h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .percentage-value {
            font-size: 3rem;
            font-weight: 800;
        }

        .warning-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1rem;
            border-left: 5px solid #dc3545;
        }

        /* Calendar Controls */
        .calendar-controls {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 2rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .year-display {
            font-size: 2rem;
            font-weight: 800;
            color: #003366;
        }

        .nav-btn {
            background: #003366;
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .nav-btn:hover {
            background: #ff9933;
            transform: translateY(-2px);
        }

        .toggle-btn {
            background: #ff9933;
            color: #003366;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            cursor: pointer;
            font-size: 1.2rem;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            margin: 1rem 0;
        }

        .toggle-btn:hover {
            background: #ffaa4d;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255,153,51,0.3);
        }

        /* Full Year Calendar Grid */
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin: 2rem 0;
        }

        .month-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            cursor: pointer;
        }

        .month-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .month-title {
            text-align: center;
            color: #003366;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #ff9933;
        }

        .weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: bold;
            color: #666;
            font-size: 0.8rem;
            margin-bottom: 0.5rem;
        }

        .days-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }

        .day-cell {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 8px;
            background: #f8f9fa;
            transition: all 0.2s;
        }

        .day-cell.present {
            background-color: #28a745;
            color: white;
            box-shadow: 0 2px 5px rgba(40,167,69,0.3);
        }

        .day-cell.absent {
            background-color: #dc3545;
            color: white;
            box-shadow: 0 2px 5px rgba(220,53,69,0.3);
        }

        .day-cell.holiday {
            background-color: #007bff;
            color: white;
            box-shadow: 0 2px 5px rgba(0,123,255,0.3);
        }

        .day-cell.empty {
            background: transparent;
            box-shadow: none;
        }

        /* Detailed Month View */
        .detailed-view {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem 0;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .detailed-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .detailed-header h3 {
            color: #003366;
            font-size: 2rem;
        }

        .close-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        .detailed-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: bold;
            color: #003366;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .detailed-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
        }

        .detailed-day {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .detailed-day.present {
            background-color: #28a745;
            color: white;
        }

        .detailed-day.absent {
            background-color: #dc3545;
            color: white;
        }

        .detailed-day.holiday {
            background-color: #007bff;
            color: white;
        }

        .detailed-day.empty {
            background: transparent;
            box-shadow: none;
        }

        .day-number {
            font-size: 1.4rem;
            font-weight: 700;
        }

        .day-status {
            font-size: 0.7rem;
            margin-top: 0.2rem;
        }

        /* Legend */
        .legend {
            display: flex;
            gap: 3rem;
            justify-content: center;
            margin: 2rem 0;
            padding: 1.5rem;
            background: white;
            border-radius: 50px;
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .color-box {
            width: 30px;
            height: 30px;
            border-radius: 8px;
        }

        .color-box.present { background: #28a745; }
        .color-box.absent { background: #dc3545; }
        .color-box.holiday { background: #007bff; }

        /* Footer */
        .footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: 3rem;
        }

        /* Logout Button */
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            margin-left: 1rem;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .calendar-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .calendar-grid {
                grid-template-columns: 1fr;
            }
            .summary-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>🏛️ PRAGATI ENGINEERING COLLEGE (Autonomous)</h1>
    </div>

    <!-- Navigation -->
    <div class="nav">
        <a href="index.php">Home</a>
        <a href="student-details.php" class="active">My Details</a>
        <span class="user-info">
            Welcome, <?php echo htmlspecialchars($student['full_name']); ?> 
            (<?php echo htmlspecialchars($student['roll_number']); ?>)
        </span>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- Main Container -->
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <span style="font-size: 2.5rem;">👨‍🎓</span>
                <h2>STUDENT ATTENDANCE DETAILS</h2>
            </div>

            <!-- Student Details from Database -->
            <div class="details-grid">
                <div class="detail-item">
                    <label>📋 Full Name:</label>
                    <span><?php echo htmlspecialchars($student['full_name']); ?></span>
                </div>
                <div class="detail-item">
                    <label>🏢 Department:</label>
                    <span><?php echo htmlspecialchars($student['department']); ?></span>
                </div>
                <div class="detail-item">
                    <label>🆔 Roll Number:</label>
                    <span><?php echo htmlspecialchars($student['roll_number']); ?></span>
                </div>
                <div class="detail-item">
                    <label>📞 Phone Number:</label>
                    <span><?php echo htmlspecialchars($student['phone_number'] ?: 'Not provided'); ?></span>
                </div>
                <div class="detail-item">
                    <label>📧 Email ID:</label>
                    <span><?php echo htmlspecialchars($student['email']); ?></span>
                </div>
                <div class="detail-item">
                    <label>📌 Section:</label>
                    <span><?php echo htmlspecialchars($student['section'] ?: 'Not assigned'); ?></span>
                </div>
            </div>

            <!-- Attendance Summary from Database -->
            <div class="summary-cards">
                <div class="summary-card working">
                    <h3>📅 Total Working Days</h3>
                    <div class="number"><?php echo $total_days; ?></div>
                </div>
                <div class="summary-card present">
                    <h3>✅ Days Present</h3>
                    <div class="number"><?php echo $present_days; ?></div>
                </div>
                <div class="summary-card absent">
                    <h3>❌ Days Absent</h3>
                    <div class="number"><?php echo $absent_days; ?></div>
                </div>
            </div>

            <!-- Attendance Percentage -->
            <?php 
            $attendance_percentage = $total_days > 0 ? round(($present_days / $total_days) * 100, 2) : 0;
            ?>
            <div class="percentage-card">
                <h3>Overall Attendance Percentage</h3>
                <div class="percentage-value"><?php echo $attendance_percentage; ?>%</div>
                <?php if($attendance_percentage < 75): ?>
                    <div class="warning-message">
                        ⚠️ Your attendance is below 75%! Please contact your class teacher immediately.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Calendar Controls -->
            <button class="toggle-btn" onclick="toggleCalendar()" id="toggleBtn">
                📅 CLICK TO VIEW FULL YEAR ATTENDANCE CALENDAR
            </button>

            <div id="calendarSection" style="display: none;">
                <div class="calendar-controls">
                    <button class="nav-btn" onclick="changeYear(-1)">← Previous Year</button>
                    <span class="year-display" id="currentYear">2026</span>
                    <button class="nav-btn" onclick="changeYear(1)">Next Year →</button>
                </div>

                <!-- Full Year Calendar Grid -->
                <div class="calendar-grid" id="calendarGrid">
                    <!-- Generated by JavaScript -->
                </div>
            </div>

            <!-- Detailed Month View -->
            <div id="detailedView" class="detailed-view" style="display: none;">
                <div class="detailed-header">
                    <h3 id="detailedMonthTitle">January 2026</h3>
                    <button class="close-btn" onclick="closeDetailedView()">✕ Close</button>
                </div>
                <div class="detailed-weekdays">
                    <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                </div>
                <div class="detailed-grid" id="detailedGrid">
                    <!-- Generated by JavaScript -->
                </div>
            </div>

            <!-- Legend -->
            <div class="legend">
                <div class="legend-item">
                    <div class="color-box present"></div>
                    <span>Present Days (Green)</span>
                </div>
                <div class="legend-item">
                    <div class="color-box absent"></div>
                    <span>Absent Days (Red)</span>
                </div>
                <div class="legend-item">
                    <div class="color-box holiday"></div>
                    <span>Public Holidays (Blue)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© 2026 Pragati Engineering College (Autonomous). All rights reserved.</p>
    </div>

    <script>
        // Global variables
        let currentYear = 2026;
        let calendarVisible = false;

        // Public holidays from PHP
        const publicHolidays = <?php echo json_encode($holidays); ?>;
        
        // Attendance data from PHP
        const attendanceData = <?php echo json_encode($attendance_data); ?>;

        // Toggle calendar visibility
        function toggleCalendar() {
            calendarVisible = !calendarVisible;
            const calendarSection = document.getElementById('calendarSection');
            const toggleBtn = document.getElementById('toggleBtn');
            
            if (calendarVisible) {
                calendarSection.style.display = 'block';
                toggleBtn.textContent = '📅 HIDE FULL YEAR CALENDAR';
                renderFullYearCalendar();
            } else {
                calendarSection.style.display = 'none';
                toggleBtn.textContent = '📅 CLICK TO VIEW FULL YEAR ATTENDANCE CALENDAR';
                closeDetailedView();
            }
        }

        // Change year
        function changeYear(delta) {
            currentYear += delta;
            document.getElementById('currentYear').textContent = currentYear;
            renderFullYearCalendar();
            closeDetailedView();
        }

        // Get attendance status for a specific date
        function getAttendanceStatus(year, month, day) {
            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            
            // Check if we have attendance data for this date
            if (attendanceData[dateStr]) {
                return attendanceData[dateStr];
            }
            
            // Check if it's a public holiday
            if (publicHolidays.includes(dateStr)) {
                return 'holiday';
            }
            
            // Check if it's a Sunday
            const date = new Date(year, month, day);
            if (date.getDay() === 0) {
                return 'holiday';
            }
            
            // Default to absent if no data
            return 'absent';
        }

        // Render full year calendar
        function renderFullYearCalendar() {
            const calendarGrid = document.getElementById('calendarGrid');
            calendarGrid.innerHTML = '';
            
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'];
            
            for (let month = 0; month < 12; month++) {
                const monthCard = document.createElement('div');
                monthCard.className = 'month-card';
                monthCard.onclick = () => showDetailedMonth(month);
                
                // Month title
                const monthTitle = document.createElement('div');
                monthTitle.className = 'month-title';
                monthTitle.textContent = monthNames[month];
                monthCard.appendChild(monthTitle);
                
                // Weekday headers
                const weekdays = document.createElement('div');
                weekdays.className = 'weekdays';
                ['S', 'M', 'T', 'W', 'T', 'F', 'S'].forEach(day => {
                    const dayDiv = document.createElement('div');
                    dayDiv.textContent = day;
                    weekdays.appendChild(dayDiv);
                });
                monthCard.appendChild(weekdays);
                
                // Days grid
                const daysGrid = document.createElement('div');
                daysGrid.className = 'days-grid';
                
                const firstDay = new Date(currentYear, month, 1).getDay();
                const lastDate = new Date(currentYear, month + 1, 0).getDate();
                
                // Empty cells for days before month starts
                for (let i = 0; i < firstDay; i++) {
                    const emptyCell = document.createElement('div');
                    emptyCell.className = 'day-cell empty';
                    daysGrid.appendChild(emptyCell);
                }
                
                // Days of the month
                for (let day = 1; day <= lastDate; day++) {
                    const dayCell = document.createElement('div');
                    dayCell.className = 'day-cell';
                    
                    const status = getAttendanceStatus(currentYear, month, day);
                    dayCell.classList.add(status);
                    dayCell.textContent = day;
                    
                    daysGrid.appendChild(dayCell);
                }
                
                monthCard.appendChild(daysGrid);
                calendarGrid.appendChild(monthCard);
            }
        }

        // Show detailed month view
        function showDetailedMonth(month) {
            const detailedView = document.getElementById('detailedView');
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'];
            
            document.getElementById('detailedMonthTitle').textContent = 
                `${monthNames[month]} ${currentYear}`;
            
            const detailedGrid = document.getElementById('detailedGrid');
            detailedGrid.innerHTML = '';
            
            const firstDay = new Date(currentYear, month, 1).getDay();
            const lastDate = new Date(currentYear, month + 1, 0).getDate();
            
            // Empty cells
            for (let i = 0; i < firstDay; i++) {
                const emptyCell = document.createElement('div');
                emptyCell.className = 'detailed-day empty';
                detailedGrid.appendChild(emptyCell);
            }
            
            // Days of month
            for (let day = 1; day <= lastDate; day++) {
                const dayCell = document.createElement('div');
                dayCell.className = 'detailed-day';
                
                const status = getAttendanceStatus(currentYear, month, day);
                dayCell.classList.add(status);
                
                const dayNumber = document.createElement('div');
                dayNumber.className = 'day-number';
                dayNumber.textContent = day;
                dayCell.appendChild(dayNumber);
                
                const statusText = document.createElement('div');
                statusText.className = 'day-status';
                
                const dateStr = `${currentYear}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                
                if (status === 'present') {
                    statusText.textContent = 'Present';
                } else if (status === 'holiday') {
                    if (publicHolidays.includes(dateStr)) {
                        statusText.textContent = 'Public Holiday';
                    } else {
                        statusText.textContent = 'Sunday';
                    }
                } else {
                    statusText.textContent = 'Absent';
                }
                
                dayCell.appendChild(statusText);
                detailedGrid.appendChild(dayCell);
            }
            
            detailedView.style.display = 'block';
        }

        // Close detailed view
        function closeDetailedView() {
            document.getElementById('detailedView').style.display = 'none';
        }

        // Initialize on page load
        window.onload = function() {
            document.getElementById('currentYear').textContent = currentYear;
        };
    </script>
</body>
</html>

<?php
// Include footer
include 'footer.php';
ob_end_flush();
?>