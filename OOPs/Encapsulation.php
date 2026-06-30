<?php

class Student {
    private $name;

    public function setName($name) {
        $this->name = $name;
    }

    public function getName() {
        return $this->name;
    }
}

$student = new Student();

$student->setName("Amisha");

echo $student->getName();

?>