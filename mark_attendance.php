<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

$message = '';
$today = date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mark_attendance'])) {
    $date = $_POST['date'];
    
    foreach ($_POST['attendance'] as $student_id => $status) {
        $remarks = mysqli_real_escape_string($conn, $_POST['remarks'][$student_id]);
        
        // Check if attendance already exists
        $check = mysqli_query($conn, "SELECT id FROM attendance WHERE student_id = $student_id AND date = '$date'");
        
        if (mysqli_num_rows($check) > 0) {
            // Update existing
            mysqli_query($conn, "UPDATE attendance SET status = '$status', remarks = '$remarks' WHERE student_id = $student_id AND date = '$date'");
        } else {
            // Insert new
            mysqli_query($conn, "INSERT INTO attendance (student_id, date, status, remarks) VALUES ($student_id, '$date', '$status', '$remarks')");
        }
    }
    $message = "Attendance marked successfully!";
}


$selected_date = isset($_POST['load_date']) ? $_POST['load_date'] : $today;


$students = mysqli_query($conn, "SELECT * FROM students ORDER BY roll_no");


$attendance_data = [];
$attendance_query = mysqli_query($conn, "SELECT student_id, status, remarks FROM attendance WHERE date = '$selected_date'");
while ($row = mysqli_fetch_assoc($attendance_query)) {
    $attendance_data[$row['student_id']] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
  
<body>
    <div class="container">
        <a href="index.php" class="back-btn">← Back to Dashboard</a>
        <h1>Mark Attendance</h1>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" class="date-selector">
            <label>Select Date:</label>
            <input type="date" name="load_date" value="<?php echo $selected_date; ?>" max="<?php echo $today; ?>">
            <button type="submit" name="load">Load</button>
        </form>

        <form method="POST">
            <input type="hidden" name="date" value="<?php echo $selected_date; ?>">
          <div class="table-responsive">  
            <table>
                <thead>
                    <tr>
                        <th>Roll No</th>
                        <th>Name</th>
                        <th>semester</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($student = mysqli_fetch_assoc($students)): ?>
                        <?php
                        $current_status = isset($attendance_data[$student['id']]) ? $attendance_data[$student['id']]['status'] : '';
                        $current_remarks = isset($attendance_data[$student['id']]) ? $attendance_data[$student['id']]['remarks'] : '';
                        ?>
                        <tr>
                            <td><?php echo $student['roll_no']; ?></td>
                            <td><?php echo $student['name']; ?></td>
                            <td><?php echo $student['semester']; ?></td>
                            <td><?php echo $student['department']; ?></td>
                            <td>
                                <select name="attendance[<?php echo $student['id']; ?>]" required>
                                    <option value="">-- Select --</option>
                                    <option value="present" <?php echo $current_status == 'present' ? 'selected' : ''; ?>>Present</option>
                                    <option value="absent" <?php echo $current_status == 'absent' ? 'selected' : ''; ?>>Absent</option>
                                    <option value="late" <?php echo $current_status == 'late' ? 'selected' : ''; ?>>Late</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="remarks[<?php echo $student['id']; ?>]" value="<?php echo $current_remarks; ?>" placeholder="Optional remarks">
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <button type="submit" name="mark_attendance" class="submit-btn">Save Attendance</button>
        </form>
    </div>
</body>
</html>