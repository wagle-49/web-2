<?php
// 57
?>
<!DOCTYPE html>
<html>
<head>
    <title>Get Cookie</title>
</head>
<body>
    <h2>Viewing Cookie on Another Page</h2>
    <?php
    if (isset($_COOKIE['username'])) {
        $username = (string)$_COOKIE['username'];
        echo "<p style='color: green; font-weight: bold;'>Hello, " . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . "! Cookie value successfully retrieved.</p>";
    } else {
        echo "<p style='color: red;'>Cookie is not set or has expired!</p>";
    }
    ?>
    <br>
    <a href="saugat_23_qno57set_cookie.php">Go back to set cookie</a>
</body>
</html>
