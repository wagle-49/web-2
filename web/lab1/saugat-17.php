<?php
function repeatFirstTwoChars($str) {
    $text = (string)$str;

    if (strlen($text) < 2) {
        return $text;
    }

    $firstTwo = substr($text, 0, 2);

    return str_repeat($firstTwo, 4);
}

$testString = "wagle";
$result = repeatFirstTwoChars($testString);

echo "Original string: '" . htmlspecialchars($testString, ENT_QUOTES, "UTF-8") . "'<br>";
echo "Resulting string: <strong>" . htmlspecialchars($result, ENT_QUOTES, "UTF-8") . "</strong>";
?>