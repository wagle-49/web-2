<?php
class StudentCounter {
    public static $total_students = 0;

    public function __construct() {
        self::$total_students++;
    }

    public static function getTotalStudents() {
        return self::$total_students;
    }
}

echo "<h3>42. Static Properties and Methods Demonstration</h3>";

echo "Initial student count: <b>" . htmlspecialchars((string)StudentCounter::getTotalStudents(), ENT_QUOTES, 'UTF-8') . "</b><br>";

$s1 = new StudentCounter();
$s2 = new StudentCounter();
$s3 = new StudentCounter();

echo "Total students after creating 3 objects: <b>" . htmlspecialchars((string)StudentCounter::getTotalStudents(), ENT_QUOTES, 'UTF-8') . "</b><br>";

echo "Direct static property access: <b>" . htmlspecialchars((string)StudentCounter::$total_students, ENT_QUOTES, 'UTF-8') . "</b><br>";
?>