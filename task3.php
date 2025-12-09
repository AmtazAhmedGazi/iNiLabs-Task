<?php

class Employee {
    private $name;
    private $salary;

   
    public function __construct($name, $salary) {
        $this->name = $name;
        $this->setSalary($salary); 
    }

   
    public function setSalary($salary) {
        if ($salary >= 0) {
            $this->salary = $salary;
        } else {
            echo "Invalid Salary! Salary cannot be negative.<br>";
        }
    }

  
    public function getSalary() {
        return $this->salary;
    }

    
    public function getName() {
        return $this->name;
    }
}


$emp1 = new Employee("Alice", 50000);
echo $emp1->getName() . "'s Salary: " . $emp1->getSalary() . "<br>";

$emp1->setSalary(60000);
echo $emp1->getName() . " New Salary: " . $emp1->getSalary() . "<br>";

$emp1->setSalary(-1000); 
?>
