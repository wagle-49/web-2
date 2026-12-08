<?php
$numerator = 100;
$denominator = 0;

try {
    if ((float)$denominator === 0.0) {
        throw new Exception("Division by zero is not allowed.");
    }

    $result = (float)$numerator / (float)$denominator;
    echo "Result: " . htmlspecialchars((string)$result, ENT_QUOTES, 'UTF-8') . "<br>";
} catch (Exception $e) {
    echo "<b>Caught Error:</b> " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "<br>";
} finally {
    echo "<i>[Finally block: Calculation attempted.]</i>";
}
?>