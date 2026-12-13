<?php
interface Shape {
    public function area(): float;
    public function perimeter(): float;
}

class Rectangle implements Shape {
    public function __construct(private float $a, private float $b) {}
    public function area(): float { return $this->a * $this->b; }
    public function perimeter(): float { return 2 * ($this->a + $this->b); }
}

class Circle implements Shape {
    public function __construct(private float $radius) {}
    public function area(): float { return pi() * $this->radius ** 2; }
    public function perimeter(): float { return 2 * pi() * $this->radius; }
}

$shapes = [
    new Rectangle(4, 5),
    new Circle(3),
    new Rectangle(2.5, 6),
    new Circle(2)
];

foreach ($shapes as $shape) {
    echo get_class($shape) . PHP_EOL;
    echo "Площадь: " . round($shape->area(), 2) . PHP_EOL;
    echo "Периметр: " . round($shape->perimeter(), 2);
}
