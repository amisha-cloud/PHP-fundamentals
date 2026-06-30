<?php

// Parent Class
class Player {

    // Static variable:
    // Shared by all objects and child classes.
    public static $team = "India is great";
}

// Child Class
// Inherits the static variable from Player.
class Cricketer extends Player {
}

echo Cricketer::$team;

?>