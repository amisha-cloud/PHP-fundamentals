<?php

class Student
{
    // Private property
    // Can only be used inside this class
    private $password = "12345";

    // Public method
    public function showPassword()
    {
        // Private property is accessible here
        echo $this->password;
    }
}

$student = new Student();

// Call public method
$student->showPassword();

echo "<br>";

// ERROR
// Cannot access private property directly
// echo $student->password;

?>