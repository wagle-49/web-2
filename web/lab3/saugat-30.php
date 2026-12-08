<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Marks Analysis</title>
</head>
<body>

    <h2>PHP Student Marks Analysis</h2>

    <?php
    $marks = array(85, 92, 78, 90, 65, 88, 79, 95, 70, 82);

    echo "<h3>1. Original Marks Array</h3>";
    echo htmlspecialchars(implode(', ', $marks), ENT_QUOTES, 'UTF-8') . "<br>";

    $total_students = count($marks);
    echo "<h3>2. Number of Students (count)</h3>";
    echo "Total students: <b>" . htmlspecialchars((string)$total_students, ENT_QUOTES, 'UTF-8') . "</b><br>";

    $total_marks = array_sum($marks);
    echo "<h3>3. Total Marks (array_sum)</h3>";
    echo "Sum of all marks: <b>" . htmlspecialchars((string)$total_marks, ENT_QUOTES, 'UTF-8') . "</b><br>";

    $average_marks = $total_students > 0 ? ($total_marks / $total_students) : 0;
    echo "<h3>4. Average Marks</h3>";
    echo "Average score: <b>" . htmlspecialchars(number_format($average_marks, 2), ENT_QUOTES, 'UTF-8') . "</b><br>";

    $highest_marks = !empty($marks) ? max($marks) : 0;
    echo "<h3>5. Highest Marks (max)</h3>";
    echo "Highest score: <b>" . htmlspecialchars((string)$highest_marks, ENT_QUOTES, 'UTF-8') . "</b><br>";

    $lowest_marks = !empty($marks) ? min($marks) : 0;
    echo "<h3>6. Lowest Marks (min)</h3>";
    echo "Lowest score: <b>" . htmlspecialchars((string)$lowest_marks, ENT_QUOTES, 'UTF-8') . "</b><br>";

    $ascending_marks = $marks;
    sort($ascending_marks);
    echo "<h3>7. Sorted in Ascending Order (sort)</h3>";
    echo htmlspecialchars(implode(', ', $ascending_marks), ENT_QUOTES, 'UTF-8') . "<br>";

    $descending_marks = $marks;
    rsort($descending_marks);
    echo "<h3>8. Sorted in Descending Order (rsort)</h3>";
    echo htmlspecialchars(implode(', ', $descending_marks), ENT_QUOTES, 'UTF-8') . "<br>";
    ?>

</body>
</html>