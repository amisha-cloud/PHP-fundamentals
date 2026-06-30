<?php

class Mobile {

    private $password = "1234";

    public function checkPassword($pass) {

        if($pass == $this->password){
            echo "Phone Unlocked";
        } else {
            echo "Wrong Password";
        }
    }
}

$phone = new Mobile();

$phone->checkPassword("12345");

?>