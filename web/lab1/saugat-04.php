<?php
function addTwoNumbers($num1, $num2) {
    return (float)$num1 + (float)$num2;
}

$number1 = 24;
$number2 = 42;
$sum = addTwoNumbers($number1, $number2);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sum Calculator</title>
</head>
<body>
    <h2>PHP Sum Function</h2>
    <p>The sum of <?php echo htmlspecialchars((string)$number1, ENT_QUOTES, "UTF-8"); ?> and <?php echo htmlspecialchars((string)$number2, ENT_QUOTES, "UTF-8"); ?> is: <strong><?php echo htmlspecialchars((string)$sum, ENT_QUOTES, "UTF-8"); ?></strong></p>
</body>
</html>