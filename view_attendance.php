<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

// Get filter parameters
$filter_semester = isset($_POST['filter_semester']) ? $_POST['filter_semester'] : '';
$filter_date = isset($_POST['filter_date']) ? $_POST['filter_date'] : date('Y-m-d');

// Build query
$where = "WHERE a.date = '$filter_date'";
if ($filter_semester) {
    $where .= " AND s.semester = '$filter_semester'";
}

$query = "SELECT s.roll_no, s.name, s.semester, a.status, a.remarks, a.date 
          FROM attendance a 
          JOIN students s ON a.student_id = s.id 
          $where 
          ORDER BY s.roll_no";

$attendance_records = mysqli_query($conn, $query);

// Get all semesters for filter
$semesters = mysqli_query($conn, "SELECT DISTINCT semester FROM students ORDER BY semester");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-btn">← Back to Dashboard</a>
        <h1>View Attendance Records</h1>

        <form method="POST" class="filters">
            <div class="filter-group">
                <label>Date:</label>
                <input type="date" name="filter_date" value="<?php echo $filter_date; ?>" max="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="filter-group">
                <label>Semester:</label>
                <select name="filter_semester">
                    <option value="">All Semesters</option>
                    <?php while ($semester = mysqli_fetch_assoc($semesters)): ?>
                        <option value="<?php echo $semester['semester']; ?>" <?php echo $filter_semester == $semester['semester'] ? 'selected' : ''; ?>>
                            <?php echo $semester['semester']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="filter-btn">Filter</button>
        </form>

        <?php
        // Calculate summary
        mysqli_data_seek($attendance_records, 0);
        $present = $absent = $late = 0;
        $temp_records = [];
        while ($row = mysqli_fetch_assoc($attendance_records)) {
            $temp_records[] = $row;
            if ($row['status'] == 'present') $present++;
            elseif ($row['status'] == 'absent') $absent++;
            elseif ($row['status'] == 'late') $late++;
        }
        ?>

        <?php if (count($temp_records) > 0): ?>
            <div class="summary">
                <div class="summary-card present">
                    <div class="number"><?php echo $present; ?></div>
                    <div class="label">Present</div>
                </div>
                <div class="summary-card absent">
                    <div class="number"><?php echo $absent; ?></div>
                    <div class="label">Absent</div>
                </div>
                <div class="summary-card late">
                    <div class="number"><?php echo $late; ?></div>
                    <div class="label">Late</div>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Semester</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($temp_records as $record): ?>
                            <tr>
                                <td><?php echo $record['roll_no']; ?></td>
                                <td><?php echo $record['name']; ?></td>
                                <td><?php echo $record['semester']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                <td>
                                    <span class="status status-<?php echo $record['status']; ?>">
                                        <?php echo ucfirst($record['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $record['remarks'] ?: '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-records">
                <h3>No attendance records found for the selected date and filters.</h3>
                <p>Please try a different date or clear the filters.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
