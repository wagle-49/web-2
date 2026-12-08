<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Array Functions Demonstration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            line-height: 1.5;
        }
        pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 4px;
            display: inline-block;
        }
    </style>
</head>
<body>

    <h2>1. Counting Functions</h2>
    <?php
    $colors = ['Red', 'Green', 'Blue', 'Green', 'Red'];
    echo "Original Array: " . htmlspecialchars(implode(', ', $colors), ENT_QUOTES, 'UTF-8') . "<br>";

    // count() - counts total elements
    echo "Total elements (count): " . htmlspecialchars((string)count($colors), ENT_QUOTES, 'UTF-8') . "<br>";

    // array_count_values() - counts frequencies of each value
    echo "Frequency of values:<br><pre>";
    echo htmlspecialchars(print_r(array_count_values($colors), true), ENT_QUOTES, 'UTF-8');
    echo "</pre>";
    ?>

    <hr>

    <h2>2. Searching Functions</h2>
    <?php
    $scores = ['Ram' => 85, 'Shyam' => 90, 'Hari' => 75];

    // in_array() - checks if a value exists (strict comparison enabled)
    if (in_array(90, $scores, true)) {
        echo "Value 90 found in the array.<br>";
    }

    // array_search() - finds key for a given value
    $key = array_search(75, $scores, true);
    if ($key !== false) {
        echo "Value 75 found under key: " . htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8') . "<br>";
    }

    // array_key_exists() - checks if a key exists
    if (array_key_exists('Ram', $scores)) {
        echo "Key 'Ram' exists in the array.<br>";
    }
    ?>

    <hr>

    <h2>3. Sorting Functions</h2>
    <?php
    $numbers = [42, 12, 89, 5, 23];
    echo "Original: " . htmlspecialchars(implode(', ', $numbers), ENT_QUOTES, 'UTF-8') . "<br>";

    // sort() - ascending order (re-indexes array)
    $ascNumbers = $numbers;
    sort($ascNumbers);
    echo "Sorted Ascending (sort): " . htmlspecialchars(implode(', ', $ascNumbers), ENT_QUOTES, 'UTF-8') . "<br>";

    // rsort() - descending order (re-indexes array)
    $descNumbers = $numbers;
    rsort($descNumbers);
    echo "Sorted Descending (rsort): " . htmlspecialchars(implode(', ', $descNumbers), ENT_QUOTES, 'UTF-8') . "<br>";
    ?>

    <hr>

    <h2>4. Processing Functions</h2>
    <?php
    $prices = [100, 200, 300];
    echo "Original Prices: " . htmlspecialchars(implode(', ', $prices), ENT_QUOTES, 'UTF-8') . "<br>";

    // array_map() - adds tax (10%) to each element
    $taxed = array_map(static function ($p) {
        return $p * 1.10;
    }, $prices);
    echo "After array_map (add 10%): " . htmlspecialchars(implode(', ', $taxed), ENT_QUOTES, 'UTF-8') . "<br>";

    // array_filter() - keeps prices greater than 150
    $filtered = array_filter($prices, static function ($p) {
        return $p > 150;
    });
    echo "After array_filter (greater than 150):<br><pre>";
    echo htmlspecialchars(print_r($filtered, true), ENT_QUOTES, 'UTF-8');
    echo "</pre>";

    // array_reduce() - adds all values together
    $total = array_reduce($prices, static function ($sum, $item) {
        return $sum + $item;
    }, 0);
    echo "Total sum (array_reduce): " . htmlspecialchars((string)$total, ENT_QUOTES, 'UTF-8');
    ?>

</body>
</html>