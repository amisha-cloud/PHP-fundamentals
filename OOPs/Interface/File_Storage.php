<?php

interface Storage
{
    public function save();
}

class LocalStorage implements Storage
{
    public function save()
    {
        echo "File Saved in Local Storage";
    }
}

class CloudStorage implements Storage
{
    public function save()
    {
        echo "File Saved in Cloud Storage";
    }
}

$local = new LocalStorage();
$cloud = new CloudStorage();

$local->save();

echo "<br>";

$cloud->save();

?>