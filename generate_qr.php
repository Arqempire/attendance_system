<?php
require_once '/config.php';

$id = (int)$_GET['id'];

$student = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT qr_token FROM students WHERE id=$id")
);

$qrData = "http://localhost/attendance_system/scan.php?token=" . $student['qr_token'];

$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($qrData);

header("Location: $qrUrl");
