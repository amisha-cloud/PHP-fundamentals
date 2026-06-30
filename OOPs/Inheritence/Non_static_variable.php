<?php

// Parent Class
class Player {

    // Non-static variable:
    // Each object gets its own copy.
    public $name = "Virat";
}

// Child Class
// Inherits the non-static variable from Player.
class Cricketer extends Player {
}

$player = new Cricketer();

echo $player->name;

?>