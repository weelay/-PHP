<?php
declare(strict_types=1);


abstract class Figure
{
    abstract public function area(): float;
    abstract public function perimeter(): float;

    public function info(): string
    {
        return sprintf(
            "%s: S = %.2f, P = %.2f",
            (new ReflectionClass($this))->getShortName(),
            $this->area(),
            $this->perimeter()
        );
    }

    public static function compareByArea(Figure $a, Figure $b): int
    {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure
{
    public function __construct(private float $side) {}

    public function area(): float
    {
        return $this->side * $this->side;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Triangle extends Figure
{
    public function __construct(
        private float $a,
        private float $b,
        private float $c
    ) {
        if ($a <= 0 || $b <= 0 || $c <= 0 ||
            $a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
            throw new InvalidArgumentException("Такие стороны не образуют треугольник");
        }
    }

    public function area(): float
    {
        // Формула Герона
        $p = $this->perimeter() / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }
}

class Circle extends Figure
{
    public function __construct(private float $radius)
    {
        if ($radius <= 0) {
            throw new InvalidArgumentException("Радиус должен быть больше нуля");
        }
    }

    public function area(): float
    {
        return pi() * $this->radius ** 2;
    }

    public function perimeter(): float
    {
        return 2 * pi() * $this->radius;
    }
}

// Создать объект Figure нельзя, потому что это абстрактный класс.
// $figure = new Figure(); // Ошибка: нельзя создать экземпляр абстрактного класса.

$figures = [
    new Square(4),
    new Triangle(3, 4, 5),
    new Circle(2)
];

usort($figures, [Figure::class, 'compareByArea']);

echo "Фигуры, отсортированные по площади:\n";
foreach ($figures as $figure) {
    echo $figure->info() . PHP_EOL;
}
