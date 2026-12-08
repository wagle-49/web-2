<?php
function upperLastThree($str) {
    $text = (string)$str;
    $length = strlen($text);

    if ($length < 3) {
        return strtoupper($text);
    }

    $remaining = substr($text, 0, $length - 3);
    $lastThree = strtoupper(substr($text, -3));

    return $remaining . $lastThree;
}

$testString = "saugat";
$result = upperLastThree($testString);

echo "Original string: '" . htmlspecialchars($testString, ENT_QUOTES, "UTF-8") . "'<br>";
echo "Modified string: <strong>" . htmlspecialchars($result, ENT_QUOTES, "UTF-8") . "</strong>";
?>