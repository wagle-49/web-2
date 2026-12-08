<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Associative Array Student Marks</title>
</head>
<body>

    <h2>PHP Associative Array Operations (Student Names &amp; Marks)</h2>

    <?php
    $students = array(
        'sandhya' => 85,
        'raj' => 90,
        'devi' => 78,
        'nani' => 92,
        'sajina' => 88
    );

    echo "<h3>1. Original Array (Keys and Values)</h3>";
    echo "<b>Keys (Student Names):</b> " . htmlspecialchars(implode(', ', array_keys($students)), ENT_QUOTES, 'UTF-8') . "<br>";
    echo "<b>Values (Marks):</b> " . htmlspecialchars(implode(', ', array_values($students)), ENT_QUOTES, 'UTF-8') . "<br><br>";

    echo "<b>Full Records:</b><br>";
    foreach ($students as $name => $mark) {
        echo htmlspecialchars(ucfirst((string)$name), ENT_QUOTES, 'UTF-8') . " =&gt; " . htmlspecialchars((string)$mark, ENT_QUOTES, 'UTF-8') . "<br>";
    }

    $search_student = 'raj';
    echo "<h3>2. Search for a Specified Student (array_key_exists)</h3>";
    if (array_key_exists($search_student, $students)) {
        echo "Student '<b>" . htmlspecialchars($search_student, ENT_QUOTES, 'UTF-8') . "</b>' was found with marks: <b>" . htmlspecialchars((string)$students[$search_student], ENT_QUOTES, 'UTF-8') . "</b><br>";
    } else {
        echo "Student '" . htmlspecialchars($search_student, ENT_QUOTES, 'UTF-8') . "' not found.<br>";
    }

    $by_name_asc = $students;
    ksort($by_name_asc);
    echo "<h3>3. Sorted by Student Name - Ascending (ksort)</h3>";
    foreach ($by_name_asc as $name => $mark) {
        echo htmlspecialchars(ucfirst((string)$name), ENT_QUOTES, 'UTF-8') . " =&gt; " . htmlspecialchars((string)$mark, ENT_QUOTES, 'UTF-8') . "<br>";
    }

    $by_name_desc = $students;
    krsort($by_name_desc);
    echo "<h3>4. Sorted by Student Name - Descending (krsort)</h3>";
    foreach ($by_name_desc as $name => $mark) {
        echo htmlspecialchars(ucfirst((string)$name), ENT_QUOTES, 'UTF-8') . " =&gt; " . htmlspecialchars((string)$mark, ENT_QUOTES, 'UTF-8') . "<br>";
    }

    $by_marks_asc = $students;
    asort($by_marks_asc);
    echo "<h3>5. Sorted by Marks - Ascending (asort)</h3>";
    foreach ($by_marks_asc as $name => $mark) {
        echo htmlspecialchars(ucfirst((string)$name), ENT_QUOTES, 'UTF-8') . " =&gt; " . htmlspecialchars((string)$mark, ENT_QUOTES, 'UTF-8') . "<br>";
    }

    $by_marks_desc = $students;
    arsort($by_marks_desc);
    echo "<h3>6. Sorted by Marks - Descending (arsort)</h3>";
    foreach ($by_marks_desc as $name => $mark) {
        echo htmlspecialchars(ucfirst((string)$name), ENT_QUOTES, 'UTF-8') . " =&gt; " . htmlspecialchars((string)$mark, ENT_QUOTES, 'UTF-8') . "<br>";
    }
    ?>

</body>
</html>