<?php

$x = array("a" => "Car", "b" => "Bike");
$y = array("c" => "Train", "d" => "Plane");

echo "X:\n";
var_dump($x);

echo "\nY:\n";
var_dump($y);

echo "\nUnion:\n";
var_dump($x + $y);

echo "\n== :\n";
var_dump($x == $y);

echo "\n!= :\n";
var_dump($x != $y);

echo "\n<> :\n";
var_dump($x <> $y);

echo "\n=== :\n";
var_dump($x === $y);

echo "\n!== :\n";
var_dump($x !== $y);

?>