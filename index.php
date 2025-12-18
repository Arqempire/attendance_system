<?php


require_once 'config.php';

// Get total students
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"))['count'];

// Get today's attendance
$today = date('Y-m-d');
$today_attendance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM attendance WHERE date = '$today'"))['count'];

// Get present today
$present_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM attendance WHERE date = '$today' AND status = 'present'"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Student Attendance Management System</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Student Attendance Management System</h1>
            <p>Smart QR-based attendance tracking for modern classrooms</p>
        </div>

        <div class="stats">
            <div class="stat-card">
                <h3>Total Students</h3>
                <div class="number"><?php echo $total_students; ?></div>
            </div>
            <div class="stat-card">
                <h3>Marked Today</h3>
                <div class="number"><?php echo $today_attendance; ?></div>
            </div>
            <div class="stat-card">
                <h3>Present Today</h3>
                <div class="number"><?php echo $present_today; ?></div>
            </div>
        </div>

        <div class="menu">
            <a href="teacher_qr.php" class="menu-item">
                <div class="icon">👨‍🏫</div>
                <h3>Teacher's QR</h3>
                <p>Display QR for students to scan</p>
            </a>
            <a href="mark_attendance.php" class="menu-item">
                <div class="icon">✓</div>
                <h3>Manual Attendance</h3>
                <p>Mark attendance manually</p>
            </a>
            <a href="view_attendance.php" class="menu-item">
                <div class="icon">📊</div>
                <h3>View Attendance</h3>
                <p>Check attendance records</p>
            </a>
            <a href="manage_students.php" class="menu-item">
                <div class="icon">👥</div>
                <h3>Manage Students</h3>
                <p>Add/Edit students</p>
            </a>
            <a href="reports.php" class="menu-item">
                <div class="icon">📈</div>
                <h3>Reports</h3>
                <p>Generate attendance reports</p>
            </a>
        </div>
    </div>
</body>
</html>