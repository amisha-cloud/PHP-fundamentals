<?php

// Parent Class
class Animal
{
    public function sound()
    {
        echo "Animal makes a sound";
    }
}

// Child Class
class Dog extends Animal
{
    public function sound()
    {
        echo "Dog barks";
    }
}

// Child Class
class Cat extends Animal
{
    public function sound()
    {
        echo "Cat meows";
    }
}

// Objects
$dog = new Dog();
$cat = new Cat();

$dog->sound();
echo "<br>";

$cat->sound();

?>