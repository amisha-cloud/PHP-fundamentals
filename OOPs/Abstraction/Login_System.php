<?php

abstract class Login
{
    abstract public function authenticate();
}

class EmailLogin extends Login
{
    public function authenticate()
    {
        echo "Login using Email and Password";
    }
}

class GoogleLogin extends Login
{
    public function authenticate()
    {
        echo "Login using Google Account";
    }
}

$email = new EmailLogin();
$google = new GoogleLogin();

$email->authenticate();
echo "<br>";
$google->authenticate();

?>