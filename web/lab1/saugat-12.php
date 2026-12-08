<?php
function findStringIndex($array, $searchString) {
    if (!is_array($array)) {
        return false;
    }

    $index = array_search((string)$searchString, $array, true);
    return $index;
}

$subjects = array("OS", "DBMS", "web-II", "Networking");
$search = "web-II";

$result = findStringIndex($subjects, $search);

if ($result !== false) {
    echo "The string '" . htmlspecialchars($search, ENT_QUOTES, "UTF-8") . "' was found at index: " . htmlspecialchars((string)$result, ENT_QUOTES, "UTF-8");
} else {
    echo "The string '" . htmlspecialchars($search, ENT_QUOTES, "UTF-8") . "' does not exist in the array.";
}
?>
