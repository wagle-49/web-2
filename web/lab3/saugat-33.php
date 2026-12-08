<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Array Slice and Splice Demonstration</title>
</head>
<body>

    <h2>PHP array_slice() and array_splice() Demonstration</h2>

    <?php
    $students = array('sandhya', 'raj', 'devi', 'nani', 'sajina', 'samina', 'nikesh', 'rupmaya', 'indra', 'rehana');

    echo "<h3>Original Array</h3>";
    echo htmlspecialchars(implode(', ', $students), ENT_QUOTES, 'UTF-8') . "<br>";

    $sliced_students = array_slice($students, 2, 4);

    echo "<h3>1. Using array_slice()</h3>";
    echo "Extracted slice (from index 2, length 4): <b>" . htmlspecialchars(implode(', ', $sliced_students), ENT_QUOTES, 'UTF-8') . "</b><br>";
    echo "Original array remains unchanged: " . htmlspecialchars(implode(', ', $students), ENT_QUOTES, 'UTF-8') . "<br>";

    $removed_elements = array_splice($students, 6, 3);

    echo "<h3>2. Using array_splice() to Remove Elements</h3>";
    echo "Removed elements: " . htmlspecialchars(implode(', ', $removed_elements), ENT_QUOTES, 'UTF-8') . "<br>";
    echo "Array after removal: <b>" . htmlspecialchars(implode(', ', $students), ENT_QUOTES, 'UTF-8') . "</b><br>";

    $replaced_elements = array_splice($students, 1, 2, array('ram', 'sita'));

    echo "<h3>3. Using array_splice() to Replace Elements</h3>";
    echo "Replaced/Removed elements: " . htmlspecialchars(implode(', ', $replaced_elements), ENT_QUOTES, 'UTF-8') . "<br>";
    echo "Final array after replacement: <b>" . htmlspecialchars(implode(', ', $students), ENT_QUOTES, 'UTF-8') . "</b><br>";
    ?>

</body>
</html>