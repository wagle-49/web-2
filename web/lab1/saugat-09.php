<?php
function isDivisibleBy5($number) {
    return ((int)$number % 5) === 0;
}

$result = null;
$num = "";

if (isset($_POST['submit9'])) {
    $raw_num = isset($_POST['number']) ? trim($_POST['number']) : "";
    if ($raw_num !== "" && is_numeric($raw_num)) {
        $num = (int)$raw_num;
        $result = isDivisibleBy5($num);
    } else {
        $num = $raw_num;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Divisible by 5 Checker</title>
</head>
<body>
    <h2>Divisible by 5 Checker</h2>
    <form method="POST" action="">
        Enter an integer: <input type="number" name="number" value="<?php echo htmlspecialchars((string)$num, ENT_QUOTES, "UTF-8"); ?>" required><br><br>
        <input type="submit" name="submit9" value="Check">
    </form>

    <?php if ($result !== null): ?>
        <h3>Result:</h3>
        <p>Is <?php echo htmlspecialchars((string)$num, ENT_QUOTES, "UTF-8"); ?> evenly divisible by 5? <strong><?php echo $result ? 'true' : 'false'; ?></strong></p>
    <?php endif; ?>
</body>
</html>