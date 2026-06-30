<?php

abstract class Notification
{
    abstract public function send();
}

class EmailNotification extends Notification
{
    public function send()
    {
        echo "Email Sent";
    }
}

class SMSNotification extends Notification
{
    public function send()
    {
        echo "SMS Sent";
    }
}

class WhatsAppNotification extends Notification
{
    public function send()
    {
        echo "WhatsApp Message Sent";
    }
}

$email = new EmailNotification();
$sms = new SMSNotification();
$whatsapp = new WhatsAppNotification();

$email->send();
echo "<br>";

$sms->send();
echo "<br>";

$whatsapp->send();

?>