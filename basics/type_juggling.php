
<?php

//php automatically converts datatype when needed

$a ="10";  //String
$b =20;     //integer

echo "String + Integer: " . ($a + $b) .  "\n"; 

$x="50";  //String
$y =50;   //String

echo "Str + Str:" .($z =$x+$y). "\n";


// Boolean conversion
$bool1 = true;   // 1
$bool2 = false;  // 0

echo "Boolean + Boolean: " . ($bool1 + $bool2) . "\n";  

$num = 10;
$str = "10";

var_dump($num == $str);  // true (value comparison)
var_dump($num === $str); // false (type + value comparison)

$value = "100 apples";
echo "Mixed string: " . ($value + 20); 