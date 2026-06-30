<?php

class Player {

    public function __construct() {
        echo "Parent Constructor<br>";
    }
}

class Cricketer extends Player {

    public function __construct() {

        parent::__construct();

        echo "Child Constructor";
    }
}

$c = new Cricketer();

?>