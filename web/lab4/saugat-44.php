<?php
namespace University\Academics {
    class Student {
        public $name = "Saugat Wagle";

        public function getDetails() {
            return "Student (from <b>University\\Academics</b> namespace): <b>" . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . "</b>";
        }
    }
}

namespace University\Administration {
    class Staff {
        public $name = "Rajkumar Shrestha";

        public function getDetails() {
            return "Staff (from <b>University\\Administration</b> namespace): <b>" . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . "</b>";
        }
    }
}

namespace {
    use University\Administration\Staff;

    echo "<h3>Namespace Demonstration</h3>";

    $student = new \University\Academics\Student();
    echo $student->getDetails() . "<br>";

    $staff = new Staff();
    echo $staff->getDetails() . "<br>";
}
