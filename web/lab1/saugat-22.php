<?php
$simpleInterest = null;
$totalAmount = null;
$error = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rawPrincipal = isset($_POST['principal']) ? trim($_POST['principal']) : "";
    $rawRate = isset($_POST['rate']) ? trim($_POST['rate']) : "";
    $rawTime = isset($_POST['time']) ? trim($_POST['time']) : "";

    if (
        $rawPrincipal === "" || !is_numeric($rawPrincipal) ||
        $rawRate === "" || !is_numeric($rawRate) ||
        $rawTime === "" || !is_numeric($rawTime)
    ) {
        $error = "Please enter valid numeric values for principal, rate, and time.";
    } else {
        $principal = (float)$rawPrincipal;
        $rate = (float)$rawRate;
        $time = (float)$rawTime;

        if ($principal < 0 || $rate < 0 || $time < 0) {
            $error = "Principal, rate, and time must be non-negative values.";
        } else {
            $simpleInterest = ($principal * $rate * $time) / 100;
            $totalAmount = $principal + $simpleInterest;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Interest Calculator</title>
</head>
<body>
    <h2>Simple Interest Calculator</h2>
    <form method="POST" action="">
        <label>Principal Amount (RS):</label><br>
        <input type="number" name="principal" step="0.01" min="0" required><br><br>

        <label>Rate of Interest (% per year):</label><br>
        <input type="number" name="rate" step="0.01" min="0" required><br><br>

        <label>Time (in years):</label><br>
        <input type="number" name="time" step="0.01" min="0" required><br><br>

        <input type="submit" value="Calculate">
    </form>

    <?php if ($error !== null): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <?php if ($simpleInterest !== null && $totalAmount !== null): ?>
        <h3>Results:</h3>
        <p>Simple Interest: <strong>Rs <?php echo htmlspecialchars(number_format($simpleInterest, 2), ENT_QUOTES, "UTF-8"); ?></strong></p>
        <p>Total Amount: <strong>Rs <?php echo htmlspecialchars(number_format($totalAmount, 2), ENT_QUOTES, "UTF-8"); ?></strong></p>
    <?php endif; ?>
</body>
</html>