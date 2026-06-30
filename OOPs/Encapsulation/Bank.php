<?php

class BankAccount {

    private $balance = 1000;

    public function deposit($amount) {
        $this->balance += $amount;
    }

    public function getBalance() {
        return $this->balance;
    }
}

$account = new BankAccount();

$account->deposit(500);

echo $account->getBalance();

?>