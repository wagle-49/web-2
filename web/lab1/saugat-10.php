<?php
function getRecursiveLength($str) {
    $str = (string)$str;
    if ($str === '') {
        return 0;
    }

    return 1 + getRecursiveLength(substr($str, 1));
}

$length = null;
$inputStr = "";

if (isset($_POST['submit10'])) {
    $inputStr = isset($_POST['mystring']) ? (string)$_POST['mystring'] : "";
    $length = getRecursiveLength($inputStr);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recursive String Length</title>
</head>
<body>
    <h2>Recursive String Length Calculator</h2>
    <form method="POST" action="">
        Enter a string: <input type="text" name="mystring" value="<?php echo htmlspecialchars($inputStr, ENT_QUOTES, "UTF-8"); ?>" required><br><br>
        <input type="submit" name="submit10" value="Calculate Length">
    </form>

    <?php if ($length !== null): ?>
        <h3>Result:</h3>
        <p>The length of "<?php echo htmlspecialchars($inputStr, ENT_QUOTES, "UTF-8"); ?>" is: <strong><?php echo htmlspecialchars((string)$length, ENT_QUOTES, "UTF-8"); ?></strong></p>
    <?php endif; ?>
</body>
</html>