<?php

class Student {

    private $marks;

    public function setMarks($marks) {

        if($marks >= 0 && $marks <= 100) {
            $this->marks = $marks;
        } else {
            echo "Invalid Marks";
        }
    }

    public function getMarks() {
        return $this->marks;
    }
}

$student = new Student();

$student->setMarks(110);

echo $student->getMarks();

?>