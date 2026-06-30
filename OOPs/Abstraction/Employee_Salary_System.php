<?php

abstract class Employee
{
    abstract public function salary();
}

class Manager extends Employee
{
    public function salary()
    {
        echo "Manager Salary = ₹80,000";
    }
}

class Developer extends Employee
{
    public function salary()
    {
        echo "Developer Salary = ₹60,000";
    }
}

class Tester extends Employee
{
    public function salary()
    {
        echo "Tester Salary = ₹40,000";
    }
}

$manager = new Manager();
$developer = new Developer();
$tester = new Tester();

$manager->salary();

echo "<br>";

$developer->salary();

echo "<br>";

$tester->salary();

?>