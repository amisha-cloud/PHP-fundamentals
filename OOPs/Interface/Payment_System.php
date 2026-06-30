<?php

// Interface
interface Payment
{
    // Every payment class must implement this method
    public function pay();
}

// UPI class
class UPI implements Payment
{
    public function pay()
    {
        echo "Payment done using UPI";
    }
}

// Credit Card class
class CreditCard implements Payment
{
    public function pay()
    {
        echo "Payment done using Credit Card";
    }
}

// Net Banking class
class NetBanking implements Payment
{
    public function pay()
    {
        echo "Payment done using Net Banking";
    }
}

// Objects
$upi = new UPI();
$card = new CreditCard();
$bank = new NetBanking();

$upi->pay();
echo "<br>";

$card->pay();
echo "<br>";

$bank->pay();

?>