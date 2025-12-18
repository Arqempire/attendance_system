<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'config.php';

// Get date range
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-01');
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d');

// Get report data
$query = "SELECT 
            s.id,
            s.roll_no,
            s.name,
            s.semester,
            COUNT(CASE WHEN a.status = 'present' THEN 1 END) as present_days,
            COUNT(CASE WHEN a.status = 'absent' THEN 1 END) as absent_days,
            COUNT(CASE WHEN a.status = 'late' THEN 1 END) as late_days,
            COUNT(a.id) as total_days
          FROM students s
          LEFT JOIN attendance a ON s.id = a.student_id 
            AND a.date BETWEEN '$start_date' AND '$end_date'
          GROUP BY s.id, s.roll_no, s.name, s.semester
          ORDER BY s.roll_no";

$report_data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Reports</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="no-print">
            <a href="index.php" class="back-btn">← Back to Dashboard</a>
        </div>
        <h1>Attendance Reports</h1>
        
        <form method="POST" class="filters no-print">
            <div class="filter-group">
                <label>Start Date:</label>
                <input type="date" name="start_date" value="<?php echo $start_date; ?>" required>
            </div>
            <div class="filter-group">
                <label>End Date:</label>
                <input type="date" name="end_date" value="<?php echo $end_date; ?>" max="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <button type="submit" class="filter-btn">Generate Report</button>
        </form>

        <button onclick="window.print()" class="print-btn no-print">🖨️ Print Report</button>

        <p><strong>Report Period:</strong> <?php echo date('M d, Y', strtotime($start_date)); ?> to <?php echo date('M d, Y', strtotime($end_date)); ?></p>
     <div class="table-responsive"> 
        <table>
            <thead>
                <tr>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>semester</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Late</th>
                    <th>Total Days</th>
                    <th>Attendance %</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($report_data)): ?>
                    <?php
                    $attendance_percentage = $row['total_days'] > 0 
                        ? round(($row['present_days'] / $row['total_days']) * 100, 2) 
                        : 0;
                    
                    $percentage_class = 'low';
                    if ($attendance_percentage >= 75) $percentage_class = 'high';
                    elseif ($attendance_percentage >= 50) $percentage_class = 'medium';
                    ?>
                    <tr>
                        <td><?php echo $row['roll_no']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['semester']; ?></td>
                        <td><?php echo $row['present_days']; ?></td>
                        <td><?php echo $row['absent_days']; ?></td>
                        <td><?php echo $row['late_days']; ?></td>
                        <td><?php echo $row['total_days']; ?></td>
                        <td>
                            <span class="percentage <?php echo $percentage_class; ?>">
                                <?php echo $attendance_percentage; ?>%
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php if (mysqli_num_rows($report_data) == 0): ?>
            <p style="text-align: center; padding: 40px; color: #999;">No attendance records found for the selected period.</p>
        <?php endif; ?>
    </div>
</body>
</html>