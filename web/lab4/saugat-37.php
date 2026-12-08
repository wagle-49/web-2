<?php
class Student {
    public $roll_number;
    public $name;
    public $course;
    public $marks;

    public function __construct($roll_number, $name, $course, $marks) {
        $this->roll_number = (int)$roll_number;
        $this->name = (string)$name;
        $this->course = (string)$course;
        $this->marks = (float)$marks;
    }

    public function displayInfo() {
        echo '<div class="card">';
        echo "<h3>Student Details</h3>";
        echo "<ul>";
        echo "<li><strong>Roll Number:</strong> " . htmlspecialchars((string)$this->roll_number, ENT_QUOTES, 'UTF-8') . "</li>";
        echo "<li><strong>Name:</strong> " . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . "</li>";
        echo "<li><strong>Course:</strong> " . htmlspecialchars($this->course, ENT_QUOTES, 'UTF-8') . "</li>";
        echo "<li><strong>Marks:</strong> " . htmlspecialchars((string)$this->marks, ENT_QUOTES, 'UTF-8') . "</li>";
        echo "</ul>";
        echo '</div>';
    }
}

$student1 = new Student(24, "Saugat Wagle", "BIM", 81);
$student1->displayInfo();
?>
</body>
</html>