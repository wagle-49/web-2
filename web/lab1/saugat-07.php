<?php
function getPoints($wins, $draws, $losses) {
    return ((int)$wins * 3) + ((int)$draws * 1) + ((int)$losses * 0);
}

$points = "";
$games = "";
$error = "";

if (isset($_POST['submit'])) {
    $raw_wins = isset($_POST['wins']) ? trim($_POST['wins']) : "";
    $raw_draws = isset($_POST['draws']) ? trim($_POST['draws']) : "";
    $raw_losses = isset($_POST['losses']) ? trim($_POST['losses']) : "";

    if (
        $raw_wins === "" || !is_numeric($raw_wins) ||
        $raw_draws === "" || !is_numeric($raw_draws) ||
        $raw_losses === "" || !is_numeric($raw_losses)
    ) {
        $error = "Please enter valid non-negative numbers for wins, draws, and losses.";
    } else {
        $wins = (int)$raw_wins;
        $draws = (int)$raw_draws;
        $losses = (int)$raw_losses;

        if ($wins >= 0 && $draws >= 0 && $losses >= 0) {
            $points = getPoints($wins, $draws, $losses);
            $games = $wins + $draws + $losses;
        } else {
            $error = "Please do not enter negative numbers!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Football Points</title>
</head>
<body>

    <h2>Football Team Calculator</h2>

    <form method="POST" action="">
        Wins: <input type="number" name="wins" min="0" required><br><br>
        Draws: <input type="number" name="draws" min="0" required><br><br>
        Losses: <input type="number" name="losses" min="0" required><br><br>
        <input type="submit" name="submit" value="Calculate">
    </form>

    <?php if ($error !== ""): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <?php if ($points !== "" && $games !== ""): ?>
        <h3>Results:</h3>
        <p>Total Games Played: <?php echo htmlspecialchars((string)$games, ENT_QUOTES, "UTF-8"); ?></p>
        <p>Total Points: <?php echo htmlspecialchars((string)$points, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

</body>
</html>