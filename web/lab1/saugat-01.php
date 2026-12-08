<?php

$name = "Saugat Wagle";
$age = 21;
$pi = 3.14;
$isStudent = true;
$hobbies = array("Travelling", "reading", "Scouting");
$nothing = null;

echo "<ul>";
echo "<li>Using echo - name: " . $name . "</li>";
print "<li>Using print - age: " . $age . "</li>";
echo "</ul>";

echo "<h3>Array contents using print_r():</h3>";
echo "<pre>";
print_r($hobbies);
echo "</pre>";

echo "<h3>Array contents using var_dump():</h3>";
echo "<pre>";
var_dump($hobbies);
echo "</pre>";

echo "<h3>Data type checking using gettype():</h3>";
echo "<ul>";
echo "<li>-\$name type: " . gettype($name) . "</li>";
echo "<li>-\$pi type: " . gettype($pi) . "</li>";
echo "<li>-\$isStudent type: " . gettype($isStudent) . "</li>";
echo "</ul>";

echo "<h3>Data type checking using var_dump():</h3>";
echo "<pre>";
var_dump($age);
var_dump($nothing);
echo "</pre>";

?>