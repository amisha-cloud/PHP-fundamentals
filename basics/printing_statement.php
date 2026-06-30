<?php
//printf for formatted output
$name ="Amisha";
$edu = "MCA";
$duration = 2;
//formatted output

//printf("My name is %s and I have completed my %s which was of %d years duration",$name, $edu ,$duration);


//sprintf for formatted but returns string
$name1 ="Anu";

$result =sprintf("Name:%s",$name1);

echo $result;

//print_r(for array and objects)
$arr = ["Apple", "Banana", "Mango"];
print_r($arr);

//var_dump(for value type and length)
$x = "Hello";
var_dump($x);

$y = 5;
var_dump($y);


//die("last line");
exit("done_ended");