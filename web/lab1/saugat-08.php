<?php
function hasSameLength($str1, $str2) {
    return strlen((string)$str1) === strlen((string)$str2);
}

$result = null;
$string1 = "";
$string2 = "";

if (isset($_POST['submit'])) {
    $string1 = isset($_POST['string1']) ? (string)$_POST['string1'] : "";
    $string2 = isset($_POST['string2']) ? (string)$_POST['string2'] : "";

    $result = hasSameLength($string1, $string2);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>String Length Checker</title>
</head>
<body>

    <h2>String Length Comparison</h2>

    <form method="POST" action="">
        <label>First String:</label><br>
        <input type="text" name="string1" value="<?php echo htmlspecialchars($string1, ENT_QUOTES, "UTF-8"); ?>" required><br><br>

        <label>Second String:</label><br>
        <input type="text" name="string2" value="<?php echo htmlspecialchars($string2, ENT_QUOTES, "UTF-8"); ?>" required><br><br>

        <input type="submit" name="submit" value="Compare">
    </form>

    <?php if ($result !== null): ?>
        <h3>Result:</h3>
        <p>
            Do both strings have the same number of characters?
            <strong><?php echo $result ? 'true (Yes)' : 'false (No)'; ?></strong>
        </p>
    <?php endif; ?>

</body>
</html>