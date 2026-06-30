<?php

class Student {

    public $name;

    // Constructor:
    // Runs automatically when object is created.
    public function __construct() {
        $this->name = "Rohit";
    }
}

$s = new Student();

echo $s->name;

?>