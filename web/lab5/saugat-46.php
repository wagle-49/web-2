<?php
$csv_file = "students.csv";

if (!file_exists($csv_file)) {
    $file = fopen($csv_file, "w");
    if ($file) {
        fputcsv($file, array("Roll", "Name", "Course", "Semester"));
        fclose($file);
    }
}

function getAllStudents($filename) {
    $students = array();
    if (file_exists($filename)) {
        $file = fopen($filename, "r");
        if ($file) {
            fgetcsv($file);
            while (($row = fgetcsv($file)) !== false) {
                if (!empty($row)) {
                    $students[] = $row;
                }
            }
            fclose($file);
        }
    }
    return $students;
}

function saveAllStudents($filename, $students) {
    $file = fopen($filename, "w");
    if ($file) {
        fputcsv($file, array("Roll", "Name", "Course", "Semester"));
        foreach ($students as $row) {
            fputcsv($file, $row);
        }
        fclose($file);
    }
}

$message = "";
$search_result = null;
$edit_student = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = isset($_POST['action']) ? (string)$_POST['action'] : '';

    if ($action === 'add') {
        $roll = trim((string)(isset($_POST['roll']) ? $_POST['roll'] : ''));
        $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
        $course = trim((string)(isset($_POST['course']) ? $_POST['course'] : ''));
        $semester = trim((string)(isset($_POST['semester']) ? $_POST['semester'] : ''));

        $students = getAllStudents($csv_file);
        $exists = false;
        foreach ($students as $s) {
            if ((string)$s[0] === $roll) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $message = "Error: Student with Roll No " . $roll . " already exists!";
        } else {
            $students[] = array($roll, $name, $course, $semester);
            saveAllStudents($csv_file, $students);
            $message = "Student record added successfully!";
        }
    } elseif ($action === 'search') {
        $search_roll = trim((string)(isset($_POST['search_roll']) ? $_POST['search_roll'] : ''));
        $students = getAllStudents($csv_file);
        foreach ($students as $s) {
            if ((string)$s[0] === $search_roll) {
                $search_result = $s;
                break;
            }
        }
        if (!$search_result) {
            $message = "No record found for Roll No: " . $search_roll;
        }
    } elseif ($action === 'delete') {
        $delete_roll = trim((string)(isset($_POST['delete_roll']) ? $_POST['delete_roll'] : ''));
        $students = getAllStudents($csv_file);
        $new_students = array();
        $found = false;

        foreach ($students as $s) {
            if ((string)$s[0] === $delete_roll) {
                $found = true;
            } else {
                $new_students[] = $s;
            }
        }

        if ($found) {
            saveAllStudents($csv_file, $new_students);
            $message = "Student record deleted successfully!";
        } else {
            $message = "Error: Roll No " . $delete_roll . " not found.";
        }
    } elseif ($action === 'edit') {
        $edit_roll = trim((string)(isset($_POST['edit_roll']) ? $_POST['edit_roll'] : ''));
        $students = getAllStudents($csv_file);
        foreach ($students as $s) {
            if ((string)$s[0] === $edit_roll) {
                $edit_student = $s;
                break;
            }
        }
    } elseif ($action === 'update') {
        $roll = trim((string)(isset($_POST['roll']) ? $_POST['roll'] : ''));
        $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
        $course = trim((string)(isset($_POST['course']) ? $_POST['course'] : ''));
        $semester = trim((string)(isset($_POST['semester']) ? $_POST['semester'] : ''));

        $students = getAllStudents($csv_file);
        foreach ($students as $index => $s) {
            if ((string)$s[0] === $roll) {
                $students[$index] = array($roll, $name, $course, $semester);
                break;
            }
        }
        saveAllStudents($csv_file, $students);
        $message = "Student record updated successfully!";
    }
}

$all_students = getAllStudents($csv_file);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Record System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            background-color: #f4f6f9;
            color: #333;
            padding: 10px;
        }
        h2, h3 {
            color: #2c3e50;
            margin-top: 0;
        }
        .card {
            background: #ffffff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        input[type="text"] {
            padding: 8px;
            margin: 4px 6px 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 140px;
        }
        input[type="submit"], button {
            padding: 8px 14px;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #1f6391;
        }
        .btn-delete {
            background-color: #c0392b !important;
        }
        .btn-update {
            background-color: #27ae60 !important;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 9px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #eaeaea;
        }
        .msg {
            padding: 10px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h2>Student Record System (CSV File)</h2>

<?php if ($message !== ""): ?>
    <div class="msg"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<div class="card">
    <h3><?php echo $edit_student ? "Update Student Record" : "Add Student Record"; ?></h3>
    <form method="POST" action="">
        <input type="hidden" name="action" value="<?php echo $edit_student ? 'update' : 'add'; ?>">

        <label>Roll:</label><br>
        <input type="text" name="roll" value="<?php echo $edit_student ? htmlspecialchars((string)$edit_student[0], ENT_QUOTES, 'UTF-8') : ''; ?>" <?php if ($edit_student) echo 'readonly'; ?> required><br>

        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo $edit_student ? htmlspecialchars((string)$edit_student[1], ENT_QUOTES, 'UTF-8') : ''; ?>" required><br>

        <label>Course:</label><br>
        <input type="text" name="course" value="<?php echo $edit_student ? htmlspecialchars((string)$edit_student[2], ENT_QUOTES, 'UTF-8') : ''; ?>" required><br>

        <label>Semester:</label><br>
        <input type="text" name="semester" value="<?php echo $edit_student ? htmlspecialchars((string)$edit_student[3], ENT_QUOTES, 'UTF-8') : ''; ?>" required><br>

        <input type="submit" value="<?php echo $edit_student ? 'Update Record' : 'Add Record'; ?>" class="<?php echo $edit_student ? 'btn-update' : ''; ?>">
        <?php if ($edit_student): ?>
            <a href="?"><button type="button">Cancel</button></a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Search / Delete Student Record</h3>
    <form method="POST" action="" style="display:inline-block; margin-right: 20px;">
        <input type="hidden" name="action" value="search">
        <label>Search by Roll:</label><br>
        <input type="text" name="search_roll" required>
        <input type="submit" value="Search">
    </form>

    <form method="POST" action="" style="display:inline-block;">
        <input type="hidden" name="action" value="delete">
        <label>Delete by Roll:</label><br>
        <input type="text" name="delete_roll" required>
        <input type="submit" value="Delete" class="btn-delete">
    </form>

    <?php if ($search_result): ?>
        <h4>Search Result:</h4>
        <table>
            <tr><th>Roll</th><th>Name</th><th>Course</th><th>Semester</th></tr>
            <tr>
                <td><?php echo htmlspecialchars((string)$search_result[0], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$search_result[1], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$search_result[2], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$search_result[3], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        </table>
    <?php endif; ?>
</div>

<div class="card">
    <h3>All Student Records (Display &amp; Update)</h3>
    <table>
        <tr>
            <th>Roll</th>
            <th>Name</th>
            <th>Course</th>
            <th>Semester</th>
            <th>Actions</th>
        </tr>
        <?php if (!empty($all_students)): ?>
            <?php foreach ($all_students as $student): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string)$student[0], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)$student[1], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)$student[2], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)$student[3], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <form method="POST" action="" style="display:inline;">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="edit_roll" value="<?php echo htmlspecialchars((string)$student[0], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="submit" value="Edit" style="padding: 4px 8px; background-color: #27ae60; color: white; border: none; border-radius: 3px; cursor: pointer;">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">No records found.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>