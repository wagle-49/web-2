<?php
function calculateArea($base, $height, $shape) {
    $shape = strtolower(trim((string)$shape));
    $base = (float)$base;
    $height = (float)$height;

    switch ($shape) {
        case 'triangle':
            return 0.5 * $base * $height;

        case 'parallelogram':
            return $base * $height;

        default:
            return "Invalid shape! Please specify 'triangle' or 'parallelogram'.";
    }
}

$base = 20;
$height = 4;

echo "<strong>Base:</strong> " . htmlspecialchars((string)$base, ENT_QUOTES, "UTF-8") . " | <strong>Height:</strong> " . htmlspecialchars((string)$height, ENT_QUOTES, "UTF-8") . "<br><br>";
echo "Triangle Area: " . htmlspecialchars((string)calculateArea($base, $height, 'triangle'), ENT_QUOTES, "UTF-8") . "<br>";
echo "Parallelogram Area: " . htmlspecialchars((string)calculateArea($base, $height, 'parallelogram'), ENT_QUOTES, "UTF-8");
?>