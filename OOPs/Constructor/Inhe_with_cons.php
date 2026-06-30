<?php

class Player {

    public function __construct() {
        echo "Player Constructor<br>";
    }
}

class Cricketer extends Player {

}

$c = new Cricketer();

?>