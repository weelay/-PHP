<?php
declare(strict_types=1);


abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price
    ) {
        if ($price < 0) {
            throw new InvalidArgumentException("Цена не может быть отрицательной.");
        }
    }

    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}

class Book extends Product
{
    public function getDeliveryCost(): float
    {
        return $this->price >= 1000 ? 0.0 : 300.0;
    }

    public function getCategory(): string
    {
        return "Книги";
    }
}

class Appliance extends Product
{
    public function getDeliveryCost(): float
    {
        return max($this->price * 0.05, 500.0);
    }

    public function getCategory(): string
    {
        return "Бытовая техника";
    }
}

class DigitalProduct extends Product
{
    public function getDeliveryCost(): float
    {
        return 0.0;
    }

    public function getCategory(): string
    {
        return "Цифровой товар";
    }
}

function printCart(array $products): void
{
    $sum = 0.0;

    echo "Корзина:\n";
    foreach ($products as $product) {
        if (!$product instanceof Product) {
            throw new InvalidArgumentException("В корзине должны быть объекты Product.");
        }

        $delivery = $product->getDeliveryCost();
        $total = $product->getTotalPrice();
        $sum += $total;

        echo "Товар: " . $product->getTitle() . PHP_EOL;
        echo "Категория: " . $product->getCategory() . PHP_EOL;
        echo "Цена: " . number_format($product->getPrice(), 2, '.', '') . " руб.\n";
        echo "Доставка: " . number_format($delivery, 2, '.', '') . " руб.\n";
        echo "Итого: " . number_format($total, 2, '.', '') . " руб.\n";
        echo "-------------------------\n";
    }

    echo "Общая сумма корзины: " . number_format($sum, 2, '.', '') . " руб.\n";
}

$products = [
    new Book("PHP для начинающих", 800),
    new Appliance("Электрический чайник", 5000),
    new DigitalProduct("Электронный курс", 1500)
];

printCart($products);
