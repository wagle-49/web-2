<?php
interface Grader {
    public function calculateGrade($marks);
}

abstract class Person {
    protected $name;

    public function __construct($name) {
        $this->name = (string)$name;
    }

    abstract public function getDetails();
}

class Student extends Person implements Grader {
    private $marks;

    public function __construct($name, $marks) {
        parent::__construct($name);
        $this->marks = (float)$marks;
    }

    public function getDetails() {
        return "Student Name: <b>" . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . "</b>, Marks: <b>" . htmlspecialchars((string)$this->marks, ENT_QUOTES, 'UTF-8') . "</b>";
    }

    public function calculateGrade($marks) {
        $score = (float)$marks;
        if ($score >= 80) {
            return "Distinction (A)";
        }
        if ($score >= 60) {
            return "First Division (B)";
        }
        return "Second Division (C)";
    }
}

echo "<h3>41. Abstract Class and Interface Demonstration</h3>";

$student = new Student("Saugat Wagle", 88);
echo $student->getDetails() . "<br>";
echo "Grade: <b>" . htmlspecialchars($student->calculateGrade(88), ENT_QUOTES, 'UTF-8') . "</b><br>";
?>