<?php
function ageInDays($years) {
    return (int)$years * 365;
}

$days = null;
$years = "";

if (isset($_GET['years'])) {
    $raw_years = trim($_GET['years']);

    if ($raw_years !== "" && is_numeric($raw_years) && $raw_years >= 0) {
        $years = (int)$raw_years;
        $days = ageInDays($years);
    } else {
        $years = $raw_years;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Age in Days Calculator</title>
</head>
<body>
    <h2>Age in Days Calculator</h2>

    <form method="GET" action="">
        <label for="years">Enter age in years:</label><br><br>
        <input type="number" id="years" name="years" value="<?php echo htmlspecialchars((string)$years, ENT_QUOTES, "UTF-8"); ?>" required min="0"><br><br>

        <button type="submit">Calculate Days</button>
    </form>

    <?php if ($days !== null): ?>
        <h3>Result:</h3>
        <p><strong><?php echo htmlspecialchars((string)$years, ENT_QUOTES, "UTF-8"); ?></strong> years is approximately <strong><?php echo htmlspecialchars((string)$days, ENT_QUOTES, "UTF-8"); ?></strong> days old.</p>
    <?php endif; ?>
</body>
</html>