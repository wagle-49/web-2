<?php
$filename = "student_sample.txt";
$new_filename = "student_renamed.txt";

echo "<h3>PHP File Handling Operations</h3>";

if (file_exists($filename)) {
    echo "File '" . htmlspecialchars($filename, ENT_QUOTES, 'UTF-8') . "' already exists.<br>";
} else {
    echo "File '" . htmlspecialchars($filename, ENT_QUOTES, 'UTF-8') . "' does not exist. It will be created.<br>";
}

$file = fopen($filename, "w");
if ($file) {
    echo "File opened successfully using fopen().<br>";

    $data = "Roll: 101, Name: Saugat Wagle, Course: BIM, Marks: 90\n";
    fwrite($file, $data);
    echo "Data written successfully using fwrite().<br>";

    fclose($file);
    echo "File closed successfully using fclose().<br><br>";
} else {
    echo "Error: Could not open file for writing.<br>";
}

echo "<b>Reading File Content:</b><br>";
$read_file = fopen($filename, "r");
if ($read_file) {
    while (($line = fgets($read_file)) !== false) {
        echo htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . "<br>";
    }
    fclose($read_file);
}

echo "<br>";

$permissions = fileperms($filename);
$octal_perms = substr(sprintf('%o', $permissions), -4);
echo "Current file permissions: <b>" . htmlspecialchars($octal_perms, ENT_QUOTES, 'UTF-8') . "</b><br>";

if (chmod($filename, 0644)) {
    echo "File permissions successfully changed using chmod().<br>";
} else {
    echo "Error changing file permissions.<br>";
}

if (rename($filename, $new_filename)) {
    echo "File successfully renamed to <b>" . htmlspecialchars($new_filename, ENT_QUOTES, 'UTF-8') . "</b> using rename().<br>";
} else {
    echo "Error renaming file.<br>";
}
?>