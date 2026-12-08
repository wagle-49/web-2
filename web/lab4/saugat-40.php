<?php
class Person {
    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = (string)$name;
        $this->age = (int)$age;
    }

    public function getPersonInfo() {
        return "Name: <b>" . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . "</b>, Age: <b>" . htmlspecialchars((string)$this->age, ENT_QUOTES, 'UTF-8') . "</b>";
    }

    public function getDetails() {
        return $this->getPersonInfo();
    }
}

class Student extends Person {
    public $course;

    public function __construct($name, $age, $course) {
        parent::__construct($name, $age);
        $this->course = (string)$course;
    }

    public function getStudentDetails() {
        return "<b>Student:</b> " . $this->getPersonInfo() . ", Course: <b>" . htmlspecialchars($this->course, ENT_QUOTES, 'UTF-8') . "</b><br>";
    }
}

class Teacher extends Person {
    public $subject;

    public function __construct($name, $age, $subject) {
        parent::__construct($name, $age);
        $this->subject = (string)$subject;
    }

    public function getTeacherDetails() {
        return "<b>Teacher:</b> " . $this->getPersonInfo() . ", Subject: <b>" . htmlspecialchars($this->subject, ENT_QUOTES, 'UTF-8') . "</b><br>";
    }
}

echo "<h3>PHP Inheritance Demonstration</h3>";

$student = new Student("Saugat Wagle", 21, "BIM");
echo $student->getStudentDetails();

$teacher = new Teacher("Raj Shrestha", 30, "Web Technology");
echo $teacher->getTeacherDetails();