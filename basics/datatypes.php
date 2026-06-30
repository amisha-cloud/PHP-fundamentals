<?php
//employee information
$EmpId = 101;           //integer
$Empname = "Amisha";    //string
$EmpSal = 2000.00;      //double
$EmpWorking = true;     //boolean

echo "Employee Name: " . $Empname . "\n";
echo "Employee ID: " . $EmpId . "\n";
echo "Employee Salary: " . $EmpSal . "\n";
echo "Employee Status: " . ($EmpWorking ? "Working" : "Not Working") . "\n";


//Compound Data Types
//array
$arr_colors =["Black","White","Green","Blue"];
print_r($arr_colors);

//objects
class Car {
   public $brand ="Toyota";
}
$Car = new Car();
echo $Car->brand;
echo ("\n");
//special dataypes
$x = NULL;
var_dump($x); 

 $handle = fopen("file.txt", "r");
var_dump($handle); 
?>

