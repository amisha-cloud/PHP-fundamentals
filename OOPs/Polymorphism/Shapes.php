<?php

class Shape
{
    public function draw()
    {
        echo "Drawing Shape";
    }
}

class Circle extends Shape
{
    public function draw()
    {
        echo "Drawing Circle";
    }
}

class Rectangle extends Shape
{
    public function draw()
    {
        echo "Drawing Rectangle";
    }
}

$circle = new Circle();
$rectangle = new Rectangle();

$circle->draw();

echo "<br>";

$rectangle->draw();

?>