<?php
function calculateTriangleArea($base, $height) {
    return 0.5 * (float)$base * (float)$height;
}

$base = 17;
$height = 5;
$area = calculateTriangleArea($base, $height);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Triangle Area Calculator</title>
</head>
<body>
    <h2>PHP Triangle Area Function</h2>
    <p>A triangle with a base of <?php echo htmlspecialchars((string)$base, ENT_QUOTES, "UTF-8"); ?> and a height of <?php echo htmlspecialchars((string)$height, ENT_QUOTES, "UTF-8"); ?> has an area of: <strong><?php echo htmlspecialchars((string)$area, ENT_QUOTES, "UTF-8"); ?></strong></p>
</body>
</html>