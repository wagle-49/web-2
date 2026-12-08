<?php
function wrapWithLastChar($str) {
    $text = (string)$str;

    if ($text === "") {
        return $text;
    }

    $lastChar = substr($text, -1);

    return $lastChar . $text . $lastChar;
}

$inputString = "WAGLE";
$result = wrapWithLastChar($inputString);

echo "Original string: '" . htmlspecialchars($inputString, ENT_QUOTES, "UTF-8") . "'<br>";
echo "Modified string: <strong>" . htmlspecialchars($result, ENT_QUOTES, "UTF-8") . "</strong>";
?>