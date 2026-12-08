<?php
function convertMinutesToSeconds($minutes) {
    return (int)$minutes * 60;
}

$minutes = 24;
$seconds = convertMinutesToSeconds($minutes);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Minute to Second Converter</title>
</head>
<body>
    <p><?php echo htmlspecialchars((string)$minutes, ENT_QUOTES, "UTF-8") . " minutes is equal to " . htmlspecialchars((string)$seconds, ENT_QUOTES, "UTF-8") . " seconds."; ?></p>
</body>
</html>