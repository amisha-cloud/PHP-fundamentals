<?php

echo "Lets understand this by implementing one game";
class Player{
    //properties
    public $name;
    public $speed;
    public $running = false;

    //Methods

    function set_name($name){
        $this->name=$name;
    }

    function get_name(){
        return $this->name;
    }

    public function stopRun() {
    $this->running = false;
}

}


echo "this is...";
$player1 = new Player();
$player1->set_name("Rohit");
echo $player1->get_name();
echo "\n";

$player2 = new Player();
$player2->set_name("Virat");
echo $player2->get_name();
echo "\n";

$player3 = new Player();
$player3->set_name("MS Dhoni");
echo $player3->get_name();
echo "\n";
?>