<?php

// Vehicle Interface
interface Vehicle {
    public function startEngine();
    public function stopEngine();
}

// Parent Class: Car
class Car implements Vehicle {
    // Encapsulated Properties
    private $make;
    private $model;
    private $year;

    // Constructor
    public function __construct($make, $model, $year) {
        $this->make = $make;
        $this->model = $model;
        $this->year = $year;
    }

    // Getter & Setter for Make
    public function getMake() {
        return $this->make;
    }
    public function setMake($make) {
        $this->make = $make;
    }

    // Getter & Setter for Model
    public function getModel() {
        return $this->model;
    }
    public function setModel($model) {
        $this->model = $model;
    }

    // Getter & Setter for Year
    public function getYear() {
        return $this->year;
    }
    public function setYear($year) {
        $this->year = $year;
    }

    // Methods
    public function start() {
        echo "Car started.<br>";
    }

    public function displayInfo() {
        echo "Make: " . $this->make . "<br>";
        echo "Model: " . $this->model . "<br>";
        echo "Year: " . $this->year . "<br>";
    }

    // Interface Methods
    public function startEngine() {
        echo "Engine started.<br>";
    }

    public function stopEngine() {
        echo "Engine stopped.<br>";
    }

    // getDescription method
    public function getDescription() {
        return "This is a Car: $this->make $this->model ($this->year)";
    }
}


// Child Class: ElectricCar
class ElectricCar extends Car {
    private $batteryCapacity;

    public function __construct($make, $model, $year, $batteryCapacity) {
        parent::__construct($make, $model, $year);
        $this->batteryCapacity = $batteryCapacity;
    }

    public function charge() {
        echo "Electric car charging...<br>";
    }

    // Overriding getDescription()
    public function getDescription() {
        return "This is an Electric Car with battery capacity: " . 
               $this->batteryCapacity . " kWh";
    }
}


// ----------- TESTING ------------

// Creating Car object
$car = new Car("Toyota", "Corolla", 2020);
$car->start();
$car->displayInfo();
echo $car->getDescription() . "<br>";
$car->startEngine();
$car->stopEngine();

echo "<br>";

// Creating ElectricCar object
$eCar = new ElectricCar("Tesla", "Model 3", 2023, 75);
$eCar->start();
$eCar->displayInfo();
$eCar->charge();
echo $eCar->getDescription();

?>
