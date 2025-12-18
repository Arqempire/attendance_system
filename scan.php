<?php
require_once 'config.php';
date_default_timezone_set("Asia/Kolkata");

if (!isset($_GET['token'])) {
    die("Invalid QR");
}

$token = mysqli_real_escape_string($conn, $_GET['token']);
$today = date('Y-m-d');

$student = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT id FROM students WHERE qr_token='$token'")
);

if (!$student) {
    die("Invalid student");
}

$student_id = $student['id'];


$check = mysqli_query($conn,
    "SELECT * FROM attendance WHERE student_id=$student_id AND date='$today'"
);

if (mysqli_num_rows($check) > 0) {
    echo "✅ Attendance already marked for today.";
    exit;
}


mysqli_query($conn,
    "INSERT INTO attendance (student_id, date, status)
     VALUES ($student_id, '$today', 'present')"
);

echo "Attendance marked successfully!";
