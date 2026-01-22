<?php

function primenumber($number) {

// Numbers less than or equal to 1 are not prime

if ($number <= 1) {

return false;

}

// Tests divisors of 2 up to the square root of the number

for ($i = 2; $i <= sqrt($number); $i++) {

// If divisible, it's not prime

if ($number % $i == 0) {

return false;

}

}

// No divisor found → it's prime

return true;

}

$numbers = [];

for ($i = 1; $i <= 5; $i++) {

echo "Enter the {$i}th number: ";

$numbers[] = intval(trim(fgets(STDIN)));

}

foreach ($numbers as $num) {
    if (primenumber($num)) {
        echo "{$num} is prime\n";
    } else {
        echo "{$num} is not prime\n";
    }
}

?>
