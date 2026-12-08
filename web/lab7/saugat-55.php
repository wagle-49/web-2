<?php
// 55

error_reporting(E_ERROR);

try {
    $connection = new mysqli('localhost', 'root', '@2005august13', 'php_college_db');
    if ((int)$connection->connect_errno !== 0) {
        throw new Exception('Database connection error');
    }
} catch (Exception $ex) {
    die(htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8'));
}

$search_course = isset($_GET['course_id']) ? trim((string)$_GET['course_id']) : '';
$search_status = isset($_GET['status']) ? trim((string)$_GET['status']) : '';
$search_roll = isset($_GET['rollno']) ? trim((string)$_GET['rollno']) : '';

$sql = "SELECT students.*, courses.title AS course_title
        FROM students
        JOIN courses ON students.course_id = courses.id
        WHERE 1=1";

if ($search_course !== '') {
    $safe_course_id = (int)$search_course;
    $sql .= " AND students.course_id = {$safe_course_id}";
}
if ($search_status !== '') {
    $safe_status = $connection->real_escape_string($search_status);
    $sql .= " AND students.status = '{$safe_status}'";
}
if ($search_roll !== '') {
    $safe_roll = $connection->real_escape_string($search_roll);
    $sql .= " AND students.rollno LIKE '%{$safe_roll}%'";
}

$students_result = $connection->query($sql);
$courses_result = $connection->query("SELECT * FROM courses");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search &amp; Filter Student Records - Q55</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f9; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; font-size: 13px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #007BFF; color: white; }
        .filter-box { background: white; padding: 15px; border-radius: 5px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); margin-bottom: 20px; display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
        .filter-group { display: flex; flex-direction: column; }
        input, select { padding: 7px; margin-top: 4px; box-sizing: border-box; width: 180px; }
        .btn-search { background: #28a745; color: white; padding: 8px 15px; border: none; cursor: pointer; height: 33px; }
        .btn-search:hover { background: #218838; }
        .btn-reset { background: #6c757d; color: white; padding: 8px 15px; text-decoration: none; display: inline-block; height: 17px; line-height: 17px; text-align: center; }
        .btn-reset:hover { background: #5a6268; }
    </style>
</head>
<body>

    <h2>Search &amp; Filter Student Records (Q55)</h2>

    <form method="GET" action="" class="filter-box">
        <div class="filter-group">
            <label>Filter by Course:</label>
            <select name="course_id">
                <option value="">-- All Courses --</option>
                <?php
                if ($courses_result) {
                    while ($c = $courses_result->fetch_assoc()):
                ?>
                    <option value="<?php echo htmlspecialchars((string)$c['id'], ENT_QUOTES, 'UTF-8'); ?>" <?php if ($search_course !== '' && (int)$search_course === (int)$c['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars((string)$c['title'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php
                    endwhile;
                }
                ?>
            </select>
        </div>

        <div class="filter-group">
            <label>Filter by Status:</label>
            <select name="status">
                <option value="">-- All Status --</option>
                <option value="Active" <?php if ($search_status === 'Active') echo 'selected'; ?>>Active</option>
                <option value="Inactive" <?php if ($search_status === 'Inactive') echo 'selected'; ?>>Inactive</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Search by Roll No:</label>
            <input type="text" name="rollno" value="<?php echo htmlspecialchars($search_roll, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter Roll No">
        </div>

        <div>
            <button type="submit" class="btn-search">Search / Filter</button>
            <a href="sandhya_23_qno55.php" class="btn-reset">Reset</a>
        </div>
    </form>

    <h3>Filtered Students List</h3>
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
        </tr>
        <?php if ($students_result && (int)$students_result->num_rows > 0): ?>
            <?php while ($row = $students_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars((string)$row['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['course_title'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['fee'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['rollno'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['address'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['dob'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['status'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" style="color: red; font-weight: bold;">No matching student records found!</td>
            </tr>
        <?php endif; ?>
    </table>

</body>
</html>