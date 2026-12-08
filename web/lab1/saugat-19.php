<?php
function wrapWithFirstThree($str) {
    $text = (string)$str;
    $length = strlen($text);
    $chars = ($length < 3) ? $text : substr($text, 0, 3);

    return $chars . $text . $chars;
}

$inputString = "JavaScript";
$result = wrapWithFirstThree($inputString);

echo "Original string: '" . htmlspecialchars($inputString, ENT_QUOTES, "UTF-8") . "'<br>";
echo "Modified string: <strong>" . htmlspecialchars($result, ENT_QUOTES, "UTF-8") . "</strong>";
?>