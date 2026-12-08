<?php
function sumOrTripleSum($num1, $num2) {
    $a = (int)$num1;
    $b = (int)$num2;
    $sum = $a + $b;

    if ($a === $b) {
        return $sum * 3;
    }

    return $sum;
}

$a = 5;
$b = 5;

$result = sumOrTripleSum($a, $b);

echo "The numbers are: " . htmlspecialchars((string)$a, ENT_QUOTES, "UTF-8") . " and " . htmlspecialchars((string)$b, ENT_QUOTES, "UTF-8") . "<br>";
echo "The result is: <strong>" . htmlspecialchars((string)$result, ENT_QUOTES, "UTF-8") . "</strong>";
?>