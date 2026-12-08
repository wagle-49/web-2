<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Array Operations - Merge, Intersect, Diff</title>
</head>
<body>

    <h2>PHP Array Operations (Class A &amp; Class B)</h2>

    <?php
    $class_a = array('sandhya', 'raj', 'devi', 'nani', 'sajina');
    $class_b = array('sajina', 'samina', 'nikesh', 'sandhya', 'rupmaya');

    $merged = array_merge($class_a, $class_b);
    $intersect = array_intersect($class_a, $class_b);
    $diff = array_diff($class_a, $class_b);

    echo "<p><strong>Class A:</strong> " . htmlspecialchars(implode(', ', $class_a), ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p><strong>Class B:</strong> " . htmlspecialchars(implode(', ', $class_b), ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p><strong>Combined Arrays (array_merge):</strong> " . htmlspecialchars(implode(', ', $merged), ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p><strong>Common Students in Both Classes (array_intersect):</strong> " . htmlspecialchars(implode(', ', $intersect), ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p><strong>Students Present Only in Class A (array_diff):</strong> " . htmlspecialchars(implode(', ', $diff), ENT_QUOTES, 'UTF-8') . "</p>";
    ?>

</body>
</html>