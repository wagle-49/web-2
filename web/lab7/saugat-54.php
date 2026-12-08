<?php
// 54

error_reporting(E_ERROR);

try {
    $connection = new mysqli('localhost', 'root', '@2005august13', 'php_college_db');
    if ((int)$connection->connect_errno !== 0) {
        throw new Exception('Database connection error');
    }
} catch (Exception $ex) {
    die(htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8'));
}

$student_id = 0;
$course_id_fk = 0;
$student_name = "";
$student_fee = "";
$student_rollno = "";
$student_phone = "";
$student_address = "";
$student_dob = "";
$student_status = "";
$course_title = "";
$course_duration = "";
$course_status = "";

$error_msg = "";
$student_update_mode = false;

if (isset($_POST['save_course'])) {
    $course_title = trim((string)(isset($_POST['course_title']) ? $_POST['course_title'] : ''));
    $course_duration = trim((string)(isset($_POST['course_duration']) ? $_POST['course_duration'] : ''));
    $course_status = trim((string)(isset($_POST['course_status']) ? $_POST['course_status'] : ''));

    if ($course_title === "" || $course_duration === "" || $course_status === "") {
        $error_msg = "All course fields are required!";
    } else {
        $safe_title = $connection->real_escape_string($course_title);
        $safe_duration = $connection->real_escape_string($course_duration);
        $safe_status = $connection->real_escape_string($course_status);

        $sql = "INSERT INTO courses (title, duration, status) VALUES ('{$safe_title}', '{$safe_duration}', '{$safe_status}')";
        $connection->query($sql);
        header("Location: sandhya_23_qno54.php");
        exit();
    }
}

if (isset($_GET['del_course'])) {
    $cid = (int)$_GET['del_course'];
    $connection->query("DELETE FROM courses WHERE id={$cid}");
    header("Location: sandhya_23_qno54.php");
    exit();
}

if (isset($_POST['save_student'])) {
    $student_name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
    $course_id_fk = (int)(isset($_POST['course_id']) ? $_POST['course_id'] : 0);
    $student_fee = trim((string)(isset($_POST['fee']) ? $_POST['fee'] : ''));
    $student_rollno = trim((string)(isset($_POST['rollno']) ? $_POST['rollno'] : ''));
    $student_phone = trim((string)(isset($_POST['phone']) ? $_POST['phone'] : ''));
    $student_address = trim((string)(isset($_POST['address']) ? $_POST['address'] : ''));
    $student_dob = trim((string)(isset($_POST['dob']) ? $_POST['dob'] : ''));
    $student_status = trim((string)(isset($_POST['status']) ? $_POST['status'] : ''));

    if ($student_name === "" || $course_id_fk <= 0 || !is_numeric($student_fee)) {
        $error_msg = "Please fill all student fields properly!";
    } else {
        $safe_name = $connection->real_escape_string($student_name);
        $safe_fee = (float)$student_fee;
        $safe_rollno = $connection->real_escape_string($student_rollno);
        $safe_phone = $connection->real_escape_string($student_phone);
        $safe_address = $connection->real_escape_string($student_address);
        $safe_dob = $connection->real_escape_string($student_dob);
        $safe_status = $connection->real_escape_string($student_status);

        $sql = "INSERT INTO students (name, course_id, fee, rollno, phone, address, dob, status) VALUES ('{$safe_name}', {$course_id_fk}, {$safe_fee}, '{$safe_rollno}', '{$safe_phone}', '{$safe_address}', '{$safe_dob}', '{$safe_status}')";
        $connection->query($sql);
        header("Location: sandhya_23_qno54.php");
        exit();
    }
}

if (isset($_POST['update_student'])) {
    $student_id = (int)(isset($_POST['id']) ? $_POST['id'] : 0);
    $student_name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
    $course_id_fk = (int)(isset($_POST['course_id']) ? $_POST['course_id'] : 0);
    $student_fee = trim((string)(isset($_POST['fee']) ? $_POST['fee'] : ''));
    $student_rollno = trim((string)(isset($_POST['rollno']) ? $_POST['rollno'] : ''));
    $student_phone = trim((string)(isset($_POST['phone']) ? $_POST['phone'] : ''));
    $student_address = trim((string)(isset($_POST['address']) ? $_POST['address'] : ''));
    $student_dob = trim((string)(isset($_POST['dob']) ? $_POST['dob'] : ''));
    $student_status = trim((string)(isset($_POST['status']) ? $_POST['status'] : ''));

    if ($student_name === "" || $course_id_fk <= 0 || !is_numeric($student_fee)) {
        $error_msg = "Please fill all student fields properly!";
        $student_update_mode = true;
    } else {
        $safe_name = $connection->real_escape_string($student_name);
        $safe_fee = (float)$student_fee;
        $safe_rollno = $connection->real_escape_string($student_rollno);
        $safe_phone = $connection->real_escape_string($student_phone);
        $safe_address = $connection->real_escape_string($student_address);
        $safe_dob = $connection->real_escape_string($student_dob);
        $safe_status = $connection->real_escape_string($student_status);

        $sql = "UPDATE students SET name='{$safe_name}', course_id={$course_id_fk}, fee={$safe_fee}, rollno='{$safe_rollno}', phone='{$safe_phone}', address='{$safe_address}', dob='{$safe_dob}', status='{$safe_status}' WHERE id={$student_id}";
        $connection->query($sql);
        header("Location: sandhya_23_qno54.php");
        exit();
    }
}

if (isset($_GET['edit_student'])) {
    $student_id = (int)$_GET['edit_student'];
    $student_update_mode = true;
    $s_res = $connection->query("SELECT * FROM students WHERE id={$student_id}");
    $s_rec = $s_res ? $s_res->fetch_assoc() : null;
    if ($s_rec) {
        $student_name = (string)$s_rec['name'];
        $course_id_fk = (int)$s_rec['course_id'];
        $student_fee = (string)$s_rec['fee'];
        $student_rollno = (string)$s_rec['rollno'];
        $student_phone = (string)$s_rec['phone'];
        $student_address = (string)$s_rec['address'];
        $student_dob = (string)$s_rec['dob'];
        $student_status = (string)$s_rec['status'];
    }
}

if (isset($_GET['del_student'])) {
    $sid = (int)$_GET['del_student'];
    $connection->query("DELETE FROM students WHERE id={$sid}");
    header("Location: sandhya_23_qno54.php");
    exit();
}

$courses_result = $connection->query("SELECT * FROM courses");
$students_result = $connection->query("SELECT students.*, courses.title AS course_title FROM students JOIN courses ON students.course_id = courses.id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Courses &amp; Students Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f9; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 10px; font-size: 13px; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #007BFF; color: white; }
        .form-container { display: flex; gap: 20px; flex-wrap: wrap; }
        form { background: white; padding: 20px; border-radius: 5px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); width: 450px; }
        input, select, textarea { width: 100%; padding: 7px; margin: 5px 0; box-sizing: border-box; }
        button { background: #28a745; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; }
        button:hover { background: #218838; }
        .update-btn { background: #ffc107; color: black; }
        .error { color: red; margin-bottom: 10px; font-weight: bold; width: 100%; }
    </style>
</head>
<body>

    <h2>College Management System - Courses &amp; Students</h2>

    <?php if ($error_msg !== ""): ?>
        <p class='error'><?php echo htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <div class="form-container">
        <form action="" method="POST">
            <h3>Add Course</h3>
            <label>Course Title:</label>
            <input type="text" name="course_title" required>

            <label>Duration:</label>
            <input type="text" name="course_duration" placeholder="e.g. 4 Years" required>

            <label>Status:</label>
            <select name="course_status" required>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
            <br><br>
            <button type="submit" name="save_course">Save Course</button>
        </form>

        <form action="" method="POST">
            <h3><?php echo $student_update_mode ? "Update Student" : "Add Student"; ?></h3>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$student_id, ENT_QUOTES, 'UTF-8'); ?>">

            <label>Full Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($student_name, ENT_QUOTES, 'UTF-8'); ?>" required>

            <label>Select Course:</label>
            <select name="course_id" required>
                <option value="">-- Select Course --</option>
                <?php
                $c_res_dropdown = $connection->query("SELECT * FROM courses");
                if ($c_res_dropdown) {
                    while ($c = $c_res_dropdown->fetch_assoc()):
                ?>
                    <option value="<?php echo htmlspecialchars((string)$c['id'], ENT_QUOTES, 'UTF-8'); ?>" <?php if ($course_id_fk === (int)$c['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars((string)$c['title'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php
                    endwhile;
                }
                ?>
            </select>

            <label>Fee:</label>
            <input type="number" step="0.01" name="fee" value="<?php echo htmlspecialchars($student_fee, ENT_QUOTES, 'UTF-8'); ?>" required>

            <label>Roll No:</label>
            <input type="text" name="rollno" value="<?php echo htmlspecialchars($student_rollno, ENT_QUOTES, 'UTF-8'); ?>" required>

            <label>Phone:</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($student_phone, ENT_QUOTES, 'UTF-8'); ?>" required>

            <label>Address:</label>
            <textarea name="address" required><?php echo htmlspecialchars($student_address, ENT_QUOTES, 'UTF-8'); ?></textarea>

            <label>Date of Birth:</label>
            <input type="date" name="dob" value="<?php echo htmlspecialchars($student_dob, ENT_QUOTES, 'UTF-8'); ?>" required>

            <label>Status:</label>
            <select name="status" required>
                <option value="Active" <?php if ($student_status === 'Active') echo 'selected'; ?>>Active</option>
                <option value="Inactive" <?php if ($student_status === 'Inactive') echo 'selected'; ?>>Inactive</option>
            </select>

            <?php if ($student_update_mode): ?>
                <button type="submit" name="update_student" class="update-btn">Update Student</button>
                <br><br>
                <a href="sandhya_23_qno54.php" style="text-decoration:none; color:gray;">Cancel Edit</a>
            <?php else: ?>
                <button type="submit" name="save_student">Save Student</button>
            <?php endif; ?>
        </form>
    </div>

    <hr style="margin: 30px 0;">

    <h3>Courses List</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Duration</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th>Action</th>
        </tr>
        <?php if ($courses_result): ?>
            <?php while ($crow = $courses_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars((string)$crow['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$crow['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$crow['duration'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$crow['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$crow['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$crow['updated_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <a href="sandhya_23_qno54.php?del_course=<?php echo urlencode((string)$crow['id']); ?>" onclick="return confirm('Deleting course will delete related students too! Proceed?');" style="color: red; text-decoration: none; font-weight: bold;">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>

    <h3>Students List (Linked with Courses)</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Fee</th>
            <th>Roll No</th>
            <th>Phone</th>
            <th>Address</th>
            <th>DOB</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th>Actions</th>
        </tr>
        <?php if ($students_result): ?>
            <?php while ($srow = $students_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars((string)$srow['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['course_title'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['fee'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['rollno'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['address'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['dob'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$srow['updated_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <a href="sandhya_23_qno54.php?edit_student=<?php echo urlencode((string)$srow['id']); ?>" style="color: #007BFF; text-decoration: none; font-weight: bold; margin-right: 5px;">Edit</a>
                    <a href="sandhya_23_qno54.php?del_student=<?php echo urlencode((string)$srow['id']); ?>" onclick="return confirm('Delete this student?');" style="color: red; text-decoration: none; font-weight: bold;">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>

</body>
</html>