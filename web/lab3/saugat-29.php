<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Array Operations Demonstration</title>
</head>
<body>

    <h2>PHP Array Operations with Student Names</h2>

    <?php
    $students = array(
        'sandhya', 'raj', 'devi', 'nani', 'sajina',
        'samina', 'nikesh', 'rupmaya', 'indra', 'rehana', 'sandhya'
    );

    echo "<h3>1. Original Array</h3>";
    echo "<pre>";
    echo htmlspecialchars(print_r($students, true), ENT_QUOTES, 'UTF-8');
    echo "</pre>";

    $total_count = count($students);
    echo "<h3>2. Count Elements (count)</h3>";
    echo "Total number of elements in the array: <b>" . htmlspecialchars((string)$total_count, ENT_QUOTES, 'UTF-8') . "</b><br>";

    $search_name = 'sandhya';
    echo "<h3>3. Search for a Specified Student (in_array &amp; array_search)</h3>";
    if (in_array($search_name, $students, true)) {
        $index = array_search($search_name, $students, true);
        echo "Student '" . htmlspecialchars($search_name, ENT_QUOTES, 'UTF-8') . "' was found at index: <b>" . htmlspecialchars((string)$index, ENT_QUOTES, 'UTF-8') . "</b><br>";
    } else {
        echo "Student '" . htmlspecialchars($search_name, ENT_QUOTES, 'UTF-8') . "' was not found.<br>";
    }

    $asc_students = $students;
    sort($asc_students);
    echo "<h3>4. Sorted in Ascending Order (sort)</h3>";
    echo "<pre>";
    echo htmlspecialchars(print_r($asc_students, true), ENT_QUOTES, 'UTF-8');
    echo "</pre>";

    $desc_students = $students;
    rsort($desc_students);
    echo "<h3>5. Sorted in Descending Order (rsort)</h3>";
    echo "<pre>";
    echo htmlspecialchars(print_r($desc_students, true), ENT_QUOTES, 'UTF-8');
    echo "</pre>";

    $reversed_students = array_reverse($desc_students);
    echo "<h3>6. Reversed Array (array_reverse)</h3>";
    echo "<pre>";
    echo htmlspecialchars(print_r($reversed_students, true), ENT_QUOTES, 'UTF-8');
    echo "</pre>";

    $updated_students = $desc_students;
    array_push($updated_students, 'ram', 'anjana');
    echo "<h3>7. After Adding New Elements (array_push)</h3>";
    echo "<pre>";
    echo htmlspecialchars(print_r($updated_students, true), ENT_QUOTES, 'UTF-8');
    echo "</pre>";

    $popped_students = $updated_students;
    array_pop($popped_students);
    echo "<h3>8. After Removing an Element (array_pop)</h3>";
    echo "<pre>";
    echo htmlspecialchars(print_r($popped_students, true), ENT_QUOTES, 'UTF-8');
    echo "</pre>";

    $unique_students = array_unique($popped_students);
    echo "<h3>9. After Removing Duplicate Values (array_unique)</h3>";
    echo "<pre>";
    echo htmlspecialchars(print_r($unique_students, true), ENT_QUOTES, 'UTF-8');
    echo "</pre>";
    ?>

</body>
</html>