<?php

// Interface
interface Vehicle
{
    public function start();
}

class Car implements Vehicle
{
    public function start()
    {
        echo "Car Started";
    }
}

class Bike implements Vehicle
{
    public function start()
    {
        echo "Bike Started";
    }
}

class Bus implements Vehicle
{
    public function start()
    {
        echo "Bus Started";
    }
}

$car = new Car();
$bike = new Bike();
$bus = new Bus();

$car->start();

echo "<br>";

$bike->start();

echo "<br>";

$bus->start();

?>