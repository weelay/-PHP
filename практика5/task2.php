<?php

$discount = 0.9;

$applyDiscount = fn($price) => $price * $discount;

echo $applyDiscount(1000) . PHP_EOL;
echo $applyDiscount(2000) . PHP_EOL;
echo $applyDiscount(3000) . PHP_EOL;

$discount = 0.5;

echo "После изменения скидки: " . $applyDiscount(1000) . PHP_EOL;

$rate = 90;

$toRubles = fn($price) => $price * $discount * $rate;

echo "Перевод в рубли: " . $toRubles(100);
?>