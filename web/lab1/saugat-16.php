<?php
function addIfToString($str) {
    $text = (string)$str;

    if (substr($text, 0, 2) === "if") {
        return $text;
    }

    return "if " . $text;
}

$testString1 = "else";
$testString2 = "if condition is true";

echo "Original 1: '" . htmlspecialchars($testString1, ENT_QUOTES, "UTF-8") . "' => Result: <strong>" . htmlspecialchars(addIfToString($testString1), ENT_QUOTES, "UTF-8") . "</strong><br>";
echo "Original 2: '" . htmlspecialchars($testString2, ENT_QUOTES, "UTF-8") . "' => Result: <strong>" . htmlspecialchars(addIfToString($testString2), ENT_QUOTES, "UTF-8") . "</strong>";
?>