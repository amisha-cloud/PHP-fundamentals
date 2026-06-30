<?php
echo "Enter day: ";
$day = trim(fgets(STDIN));

switch($day) {
    case "Monday":
        echo "Start of the week";
        break;

    case "Friday":
        echo "End of the week";
        break;
    case "Saturday":
    case "Sunday" :
        echo "Weekend";
        break; 
    default: 
        echo "Mid-week days";
}