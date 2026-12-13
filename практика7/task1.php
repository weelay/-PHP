<?php
class Product {
    public static int $total = 0;

    public function __construct() {
        self::$total++;
    }

    public static function getTotal(): int {
        return self::$total;
    }
}

$product1 = new Product();
$product2 = new Product();
$product3 = new Product();
$product4 = new Product();
$product5 = new Product();

echo "Количество созданных товаров: " . Product::getTotal() . PHP_EOL;

unset($product3);

echo "После удаления одного объекта: " . Product::getTotal() . PHP_EOL;
echo "Счётчик не изменился, потому что он увеличивается только в конструкторе.";
?>
