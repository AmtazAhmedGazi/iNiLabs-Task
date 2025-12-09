<?php


class Shape {
    public function area() {}
}


class Circle extends Shape {
    private $radius;

    public function __construct($radius) {
        $this->radius = $radius;
    }

    public function area() {
        return number_format (pi() * $this->radius * $this->radius,2,'.');
    }
}


class Rectangle extends Shape {
    private $width;
    private $height;

    public function __construct($width, $height) {
        $this->width = $width;
        $this->height = $height;
    }

    public function area() {
        return $this->width * $this->height;
    }
}

class Triangle extends Shape {
    private $base;
    private $height;

    public function __construct($base, $height) {
        $this->base = $base;
        $this->height = $height;
    }

    public function area() {
        return (0.5 * $this->base * $this->height);
    }
}



$circle = new Circle(5);
$rectangle = new Rectangle(4, 7);
$triangle = new Triangle(4, 7);

echo "Circle Area: " . $circle->area() . "<br>";
echo "Rectangle Area: " . $rectangle->area() . "<br>";
echo "Triangle Area: " . $triangle->area()

?>