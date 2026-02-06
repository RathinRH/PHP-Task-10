<?php

// Global variable
$value = 90;

// Function to add 10 to global variable
function add() {
    global $value;
    $value = $value + 10;
    echo "Value after add(): " . $value . "<br>";
}

// Function to subtract 50 from global variable
function sub() {
    global $value;
    $value = $value - 50;
    echo "Value after sub(): " . $value . "<br>";
}

// Call functions
add();
sub();

?>
