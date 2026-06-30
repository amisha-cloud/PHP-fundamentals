<?php

class Vehicle
{
    public function start()
    {
        echo "Vehicle Started";
    }
}

class Bike extends Vehicle
{
    public function start()
    {
        echo "Bike Started";
    }
}

class Car extends Vehicle
{
    public function start()
    {
        echo "Car Started";
    }
}

$bike = new Bike();
$car = new Car();

$bike->start();

echo "<br>";

$car->start();

?>