<?php

$products = [
    ['title' => 'Книга', 'price' => 500],
    ['title' => 'Рюкзак', 'price' => 2500],
    ['title' => 'Кружка', 'price' => 350],
    ['title' => 'Наушники', 'price' => 4200],
    ['title' => 'Блокнот', 'price' => 150],
];

$names = array_map(
    fn($product) => $product['title'] . " — " . $product['price'] . " руб.",
    $products
);

echo "Все товары:\n";
echo implode(PHP_EOL, $names);

$expensive = array_filter(
    $products,
    fn($product) => $product['price'] > 1000
);

echo "\nТовары дороже 1000 рублей:\n";

$expensiveNames = array_map(
    fn($product) => $product['title'],
    $expensive
);

echo implode(PHP_EOL, $expensiveNames);

$total = array_reduce(
    $products,
    fn($sum, $product) => $sum + $product['price'],
    0
);

echo "\nОбщая стоимость: $total руб.";

$discounted = array_map(
    fn($product) => [
        'title' => $product['title'],
        'price' => $product['price'] * 0.85
    ],
    $products
);

echo "\nТовары со скидкой:\n";

$discountNames = array_map(
    fn($product) => $product['title'] . " — " . $product['price'] . " руб.",
    $discounted
);

echo implode(PHP_EOL, $discountNames);
?>