<?php
define("PI", 3.14159);

$area = "";
$radius = "";
$error = "";

if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $raw_radius = isset($_POST["radius"]) ? trim($_POST["radius"]) : "";

    if ($raw_radius === "" || !is_numeric($raw_radius)) {
        $error = "Invalid! Please enter a positive radius.";
    } else {
        $radius = (float)$raw_radius;

        if ($radius > 0) {
            $area = round(PI * $radius * $radius, 2);
        } else {
            $error = "Invalid! Please enter a positive radius.";
        }
    }
}

$display_radius = ($radius !== "") ? htmlspecialchars((string)$radius, ENT_QUOTES, "UTF-8") : "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Circle Area Calculator</title>
</head>
<body>
    <h2>Circle Area Calculator</h2>

    <form method="POST" action="">
        <label for="radius">Enter the radius</label>
        <input id="radius" type="number" step="any" name="radius" value="<?php echo $display_radius; ?>" required>
        <button type="submit">Calculate</button>
    </form>

    <?php
    if ($error !== "") {
        echo "<p style=\"color:red;\">" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>";
    } elseif ($area !== "") {
        echo "<h3>Area of the circle: " . htmlspecialchars((string)$area, ENT_QUOTES, "UTF-8") . "</h3>";
    }
    ?>
</body>
</html>