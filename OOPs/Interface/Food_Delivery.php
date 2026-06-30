<?php

interface Delivery
{
    public function deliver();
}

class Swiggy implements Delivery
{
    public function deliver()
    {
        echo "Food Delivered by Swiggy";
    }
}

class Zomato implements Delivery
{
    public function deliver()
    {
        echo "Food Delivered by Zomato";
    }
}

$swiggy = new Swiggy();
$zomato = new Zomato();

$swiggy->deliver();

echo "<br>";

$zomato->deliver();

?>