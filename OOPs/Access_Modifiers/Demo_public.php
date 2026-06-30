<?php

class Student
{
    // Public property
    // Anyone can access this variable
    public $name = "Amit";

    // Public method
    // Anyone can call this method
    public function show()
    {
        echo "Hello, I am " . $this->name;
    }
}

// Creating object
$student = new Student();

// Access public property from outside the class
echo $student->name;

echo "<br>";

// Call public method from outside the class
$student->show();

?>