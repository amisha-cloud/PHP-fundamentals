<?php

class Student
{
    // Protected property
    // Accessible inside this class and child classes
    protected $marks = 90;
}

class Result extends Student
{
    public function showMarks()
    {
        // Accessing protected property from child class
        echo $this->marks;
    }
}

$result = new Result();

// Access through child class method
$result->showMarks();

echo "<br>";

// ERROR
// Cannot access protected property directly
// echo $result->marks;

?>