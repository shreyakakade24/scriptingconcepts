<?php
function localExample() {
    $localVar = "I am local";
    echo $localVar;
}
localExample(); // Works
// echo $localVar; // Error: Cannot access local variable outside function
?>