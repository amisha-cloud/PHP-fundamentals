<?php

abstract class Payment
{
    abstract public function pay();
}

class UPI extends Payment
{
    public function pay()
    {
        echo "Payment Successful using UPI";
    }
}

class CreditCard extends Payment
{
    public function pay()
    {
        echo "Payment Successful using Credit Card";
    }
}

class NetBanking extends Payment
{
    public function pay()
    {
        echo "Payment Successful using Net Banking";
    }
}

$upi = new UPI();
$card = new CreditCard();
$bank = new NetBanking();

$upi->pay();

echo "<br>";

$card->pay();

echo "<br>";

$bank->pay();

?>