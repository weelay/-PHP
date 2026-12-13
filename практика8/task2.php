<?php
class Cart {
    private array $items = [];

    public function __construct(array $items = []) {
        foreach ($items as $name => $price) {
            $this->addItem((string)$name, (float)$price);
        }
    }

    public function addItem(string $name, float $price): void {
        if ($price < 0) {
            throw new InvalidArgumentException("Цена товара не может быть отрицательной.");
        }

        $this->items[$name] = $price;
        echo "Добавлен товар: " . $name . " — " . $price . " руб.\n";
    }

    public function removeItem(string $name): void {
        if (isset($this->items[$name])) {
            unset($this->items[$name]);
            echo "Товар " . $name . " удалён из корзины.\n";
        } else {
            echo "Товар " . $name . " не найден.\n";
        }
    }

    public function getTotal(): float {
        return array_sum($this->items);
    }

    public function __destruct() {
        echo "\nКорзина закрыта. Товаров: " . count($this->items)
            . ", сумма: " . $this->getTotal() . " руб.\n";
    }
}

try {
    $cart = new Cart([
        "Клавиатура" => 1500,
        "Мышь" => 800,
        "Коврик" => 500
    ]);

    echo "\nТекущая сумма: " . $cart->getTotal() . " руб.\n";

    $cart->addItem("Наушники", 2500);
    echo "Сумма после добавления: " . $cart->getTotal() . " руб.\n";

    $cart->removeItem("Мышь");
    echo "Сумма после удаления: " . $cart->getTotal() . " руб.\n";

} catch (InvalidArgumentException $error) {
    echo "Ошибка: " . $error->getMessage() . PHP_EOL;
}
?>
