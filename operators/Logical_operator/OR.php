<?php

$age = 16;
$hasPermission = true;

if ($age >= 18 || $hasPermission) {
    echo "Allowed";
} else {
    echo "Not Allowed";
}

?>