<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'config.php';

// Generate or get today's session token
$today = date('Y-m-d');
$session_query = mysqli_query($conn, "SELECT * FROM attendance_sessions WHERE date = '$today' AND status = 'active'");

if (mysqli_num_rows($session_query) == 0) {
    // Create new session for today
    $session_token = uniqid("SESSION_" . date('Ymd') . "_");
    mysqli_query($conn, "INSERT INTO attendance_sessions (date, session_token, status) VALUES ('$today', '$session_token', 'active')");
} else {
    $session = mysqli_fetch_assoc($session_query);
    $session_token = $session['session_token'];
    $session_id = $session['id'];
}

// Handle session control
if (isset($_POST['end_session'])) {
    mysqli_query($conn, "UPDATE attendance_sessions SET status = 'ended', end_time = NOW() WHERE date = '$today'");
    header("Location: teacher_qr.php");
    exit;
}

if (isset($_POST['new_session'])) {
    mysqli_query($conn, "UPDATE attendance_sessions SET status = 'ended' WHERE date = '$today'");
    $new_token = uniqid("SESSION_" . date('Ymd') . "_");
    mysqli_query($conn, "INSERT INTO attendance_sessions (date, session_token, status) VALUES ('$today', '$new_token', 'active')");
    header("Location: teacher_qr.php");
    exit;
}

// Get current session info
$session_query = mysqli_query($conn, "SELECT * FROM attendance_sessions WHERE date = '$today' AND status = 'active'");
$session = mysqli_fetch_assoc($session_query);
$session_token = $session['session_token'];
$session_id = $session['id'];

// Get today's attendance count
$attendance_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM attendance WHERE date = '$today'"))['count'];

// Get recent scans (last 10)
$recent_scans = mysqli_query($conn, "SELECT s.name, s.roll_no, s.semester, a.time 
                                      FROM attendance a 
                                      JOIN students s ON a.student_id = s.id 
                                      WHERE a.date = '$today' 
                                      ORDER BY a.time DESC 
                                      LIMIT 10");

// Generate QR URL
$qr_url = "http://" . $_SERVER['HTTP_HOST'] . "/attendance_system/student_scan.php?session=" . $session_token;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Teacher's Attendance QR</title>
    <meta http-equiv="refresh" content="10">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-btn">← Back to Dashboard</a>
        <h1>👨‍🏫 Teacher's Attendance QR Code</h1>

        <div class="session-info">
            <h3>📅 Session: <?php echo date('F d, Y'); ?></h3>
            <p><strong>Status:</strong> Active Session</p>
            <p><strong>Students Scanned:</strong> <span class="count-badge"><?php echo $attendance_count; ?></span></p>
            <div class="session-controls">
                <form method="POST" style="display: inline;">
                    <button type="submit" name="end_session" class="end-btn" onclick="return confirm('End this session? Students will not be able to scan anymore.')">
                        🛑 End Session
                    </button>
                </form>
                <form method="POST" style="display: inline;">
                    <button type="submit" name="new_session" class="new-btn" onclick="return confirm('Start a new session? This will generate a new QR code.')">
                        🔄 New Session
                    </button>
                </form>
                <button onclick="location.reload()" class="refresh-btn">
                    ↻ Refresh
                </button>
            </div>
        </div>

        <div class="qr-display">
            <h2>📱 Students: Scan This QR Code</h2>
            <img src="https://api.qrserver.com/v1/create-qr-code/?data=<?php echo urlencode($qr_url); ?>" 
                 alt="Attendance QR Code">
            <p>Display this QR code for students to scan</p>
            <p style="font-size: 0.9rem; color: #999;">Auto-refreshes every 10 seconds</p>
        </div>

        <div class="live-feed">
            <h3>
                <span class="pulse"></span>
                Live Attendance Feed
            </h3>
            <?php if (mysqli_num_rows($recent_scans) > 0): ?>
                <?php while ($scan = mysqli_fetch_assoc($recent_scans)): ?>
                    <div class="scan-item">
                        <div class="student-info">
                            <strong><?php echo $scan['name']; ?></strong> (<?php echo $scan['roll_no']; ?>)
                            <br>
                            <small><?php echo $scan['semester']; ?></small>
                        </div>
                        <div class="time-info">
                            <?php echo date('h:i A', strtotime($scan['time'])); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 20px;">
                    No scans yet. Waiting for students...
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>