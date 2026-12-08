<?php
// 52

error_reporting(E_ERROR);

try {
    $connection = new mysqli('localhost', 'root', 'password');

    if ((int)$connection->connect_errno !== 0) {
        throw new Exception('Database connection error');
    }

    echo "<strong>Connection success</strong>";
} catch (Exception $ex) {
    die(htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8'));
}
?>