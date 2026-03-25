<?php
// String
$name = "Shreya";
echo "Name: " . $name . "<br>";

// Integer
$age = 22;
echo "Age: " . $age . "<br>";

// Float / Double
$price = 99.99;
echo "Price: " . $price . "<br>";

// Boolean
$isStudent = true;
echo "Is Student? " . ($isStudent ? "Yes" : "No") . "<br>";

// Array
$fruits = array("Apple", "Banana", "Mango");
echo "First Fruit: " . $fruits[0] . "<br>";

// Null
$city = null;
echo "City: " . var_export($city, true) . "<br>";

// Object
class Car {
    public $color;
    function __construct($c) {
        $this->color = $c;
    }
}
$myCar = new Car("Red");
echo "Car color: " . $myCar->color . "<br>";
?>