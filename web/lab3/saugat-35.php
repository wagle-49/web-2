<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Multidimensional Array Student Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
            background-color: #f9f9f9;
        }
        h2, h3 {
            color: #2c3e50;
        }
        form {
            background: #fff;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            max-width: 600px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        label {
            font-weight: bold;
        }
        input[type="text"] {
            padding: 6px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            padding: 7px 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 600px;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .summary {
            background: #fff;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            max-width: 600px;
        }
    </style>
</head>
<body>

    <h2>Student Records Management System</h2>

    <?php
    $students = array(
        array("roll" => 101, "name" => "sandhya sunuwar", "course" => "BIM", "marks" => 88),
        array("roll" => 102, "name" => "raj shrestha", "course" => "BIM", "marks" => 92),
        array("roll" => 103, "name" => "devi gurung", "course" => "BIM", "marks" => 76),
        array("roll" => 104, "name" => "nani thapa", "course" => "BIM", "marks" => 85),
        array("roll" => 105, "name" => "sajina magar", "course" => "BIM", "marks" => 90)
    );

    foreach ($students as $index => $student) {
        $students[$index]['name'] = ucwords(strtolower(trim((string)$student['name'])));
    }

    $search_result = array();
    $search_query = "";
    $has_searched = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_submit']));

    if ($has_searched) {
        $search_query = isset($_POST['search_query']) ? trim((string)$_POST['search_query']) : "";
        if ($search_query !== "") {
            foreach ($students as $student) {
                if ((string)$student['roll'] === $search_query || stripos((string)$student['name'], $search_query) !== false) {
                    $search_result[] = $student;
                }
            }
        }
    }

    $sorted_students = $students;
    usort($sorted_students, "compareMarksDesc");

    function compareMarksDesc($a, $b) {
        if ($a['marks'] === $b['marks']) {
            return 0;
        }
        return ($a['marks'] < $b['marks']) ? 1 : -1;
    }

    $total_students = count($students);
    $total_marks = 0;
    foreach ($students as $student) {
        $total_marks += (int)$student['marks'];
    }
    $average_marks = $total_students > 0 ? ($total_marks / $total_students) : 0;
    ?>

    <form method="POST" action="">
        <label>Search Student (Roll No or Name):</label><br><br>
        <input type="text" name="search_query" value="<?php echo htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8'); ?>" placeholder="e.g. 101 or Sandhya" required>
        <input type="submit" name="search_submit" value="Search">
        <?php if ($search_query !== ""): ?>
            <a href="" style="margin-left: 10px; text-decoration: none; color: #007bff;">Reset</a>
        <?php endif; ?>
    </form>

    <?php if ($has_searched): ?>
        <h3>Search Results:</h3>
        <?php if (!empty($search_result)): ?>
            <table>
                <tr>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Marks</th>
                </tr>
                <?php foreach ($search_result as $s): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string)$s['roll'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)$s['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)$s['course'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)$s['marks'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p style="color: red;">No student found matching "<?php echo htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8'); ?>".</p>
        <?php endif; ?>
    <?php endif; ?>

    <h3>Complete Student Records (Sorted by Marks - Descending)</h3>
    <table>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Course</th>
            <th>Marks</th>
        </tr>
        <?php foreach ($sorted_students as $student): ?>
        <tr>
            <td><?php echo htmlspecialchars((string)$student['roll'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$student['name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$student['course'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars((string)$student['marks'], ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="summary">
        <h3>Class Summary</h3>
        <b>Total Students:</b> <?php echo htmlspecialchars((string)$total_students, ENT_QUOTES, 'UTF-8'); ?><br>
        <b>Total Marks:</b> <?php echo htmlspecialchars((string)$total_marks, ENT_QUOTES, 'UTF-8'); ?><br>
        <b>Average Marks:</b> <b><?php echo htmlspecialchars(number_format($average_marks, 2), ENT_QUOTES, 'UTF-8'); ?></b>
    </div>

</body>
</html>