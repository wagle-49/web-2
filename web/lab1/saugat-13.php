<?php
function getValueAtIndex($array, $index) {
    if (!is_array($array)) {
        return null;
    }

    if (array_key_exists($index, $array)) {
        return $array[$index];
    } else {
        return null;
    }
}

$subjects = array("OS", "DBMS", "web-II", "Networking");
$targetIndex = 2;

$result = getValueAtIndex($subjects, $targetIndex);

if ($result !== null) {
    echo "The subject at index " . htmlspecialchars((string)$targetIndex, ENT_QUOTES, "UTF-8") . " is: <strong>" . htmlspecialchars((string)$result, ENT_QUOTES, "UTF-8") . "</strong>";
} else {
    echo "The specified index does not exist in the array.";
}
?>