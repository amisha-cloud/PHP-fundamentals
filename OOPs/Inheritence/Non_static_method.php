<?php

// Parent Class
class Player {

    // Non-static method:
    // Called using an object.
    public function play() {
        echo "Player is playing";
    }
}

// Child Class
// Inherits the play() method from Player.
class Cricketer extends Player {
}

$player = new Cricketer();

$player->play();

?>