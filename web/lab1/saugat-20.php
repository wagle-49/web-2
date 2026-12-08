<?php
function findLargestNumber($num1, $num2, $num3) {
    $largest = max((int)$num1, (int)$num2, (int)$num3);
    return $largest;
}

$a = 45;
$b = 89;
$c = 23;

$result = findLargestNumber($a, $b, $c);

echo "The three numbers are: " . htmlspecialchars((string)$a, ENT_QUOTES, "UTF-8") . ", " . htmlspecialchars((string)$b, ENT_QUOTES, "UTF-8") . ", and " . htmlspecialchars((string)$c, ENT_QUOTES, "UTF-8") . "<br>";
echo "The largest number is: <strong>" . htmlspecialchars((string)$result, ENT_QUOTES, "UTF-8") . "</strong>";
?>