<?php
class Animal {
    public function makeSound() {
        return "Some generic animal sound";
    }
}


class Dog extends Animal {
    public function makeSound() {
        return "Woof! Woof!";
    }
}


class Cat extends Animal {
    public function makeSound() {
        return "Meow Meow!";
    }
}


class Cow extends Animal {
    public function makeSound() {
        return "Moo Moo!";
    }
}


function playSound(Animal $animal) {
    echo $animal->makeSound() . "<br>";
}

$dog = new Dog();
$cat = new Cat();
$cow = new Cow();

playSound($dog);
playSound($cat);
playSound($cow);

?>
