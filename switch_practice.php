<?php
$num1 = 10;
$num2 = 5;
$choice = 4;   // Change from 1 to 5

switch ($choice) {

    case 1:
        echo "Addition = " . ($num1 + $num2);
        break;

    case 2:
        echo "Subtraction = " . ($num1 - $num2);
        break;

    case 3:
        echo "Multiplication = " . ($num1 * $num2);
        break;

    case 4:
        echo "Division = " . ($num1 / $num2);
        break;

    case 5:
        echo "Modulus = " . ($num1 % $num2);
        break;

    default:
        echo "Invalid Choice";
}
?>
