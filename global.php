<?php
$globalVar = "I am global";

function globalExample() {
    global $globalVar; // Access global variable inside function
    echo $globalVar;
}

globalExample(); // Outputs: I am global
?>