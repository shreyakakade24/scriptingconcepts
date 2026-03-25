<?php
function staticExample() {
    static $count = 0; // Keeps value between calls
    $count++;
    echo "Count: " . $count . "<br>";
}

staticExample(); // Count: 1
staticExample(); // Count: 2
staticExample(); // Count: 3
?>