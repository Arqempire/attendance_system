<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

$message = '';

// Handle Add Student
if (isset($_POST['add_student'])) {
    $roll_no = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $qr_token = mysqli_real_escape_string($conn, $_POST['qr_token']);
    
    $sql = "INSERT INTO students (roll_no, name, semester, email, qr_token) VALUES ('$roll_no', '$name', '$semester', '$email', '$qr_token')";
    if (mysqli_query($conn, $sql)) {
        $message = "Student added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Handle Delete Student
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE id = $id");
    $message = "Student deleted successfully!";
}

// Handle Update Student
if (isset($_POST['update_student'])) {
    $id = (int)$_POST['id'];
    $roll_no = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $qr_token = mysqli_real_escape_string($conn, $_POST['qr_token']);
    
    $sql = "UPDATE students SET roll_no='$roll_no', name='$name', semester='$semester', email='$email' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $message = "Student updated successfully!";
    }
}


$students = mysqli_query($conn, "SELECT * FROM students ORDER BY roll_no");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Manage Students</title>
  
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-btn">← Back to Dashboard</a>
        <h1>Manage Students</h1>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="form-section">
            <h2>Add New Student</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Roll Number:</label>
                    <input type="text" name="roll_no" required>
                </div>
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>semester:</label>
                    <input type="text" name="semester" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email">
                </div>
                <button type="submit" name="add_student" class="btn">Add Student</button>
            </form>
        </div>

        <h2>Student List</h2>
     <div class="table-responsive">   
        <table>
            <thead>
                <tr>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>semester</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($student = mysqli_fetch_assoc($students)): ?>
                    <tr>
                        <td><?php echo $student['roll_no']; ?></td>
                        <td><?php echo $student['name']; ?></td>
                        <td><?php echo $student['semester']; ?></td>
                        <td><?php echo $student['email']; ?></td>
                        <td>
                            <button onclick="editStudent(<?php echo htmlspecialchars(json_encode($student)); ?>)" class="action-btn edit-btn">Edit</button>
                            <a href="?delete=<?php echo $student['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Edit Student</h2>
            <form method="POST">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label>Roll Number:</label>
                    <input type="text" name="roll_no" id="edit_roll_no" required>
                </div>
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>semester:</label>
                    <input type="text" name="semester" id="edit_class" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" id="edit_email">
                </div>
                <button type="submit" name="update_student" class="btn">Update Student</button>
            </form>
        </div>
    </div>

    <script>
        function editStudent(student) {
            document.getElementById('edit_id').value = student.id;
            document.getElementById('edit_roll_no').value = student.roll_no;
            document.getElementById('edit_name').value = student.name;
            document.getElementById('edit_semester').value = student.semester;
            document.getElementById('edit_email').value = student.email;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(event) {
            var modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>