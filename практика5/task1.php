<?php

$square = fn($x) => $x * $x;
$isEven = fn($x) => $x % 2 == 0;
$greet = fn($name) => "Привет, $name!";
$max = fn($a, $b) => $a > $b ? $a : $b;

echo "Квадрат 5: " . $square(5) . PHP_EOL;
echo "Квадрат 7: " . $square(7) . PHP_EOL;

echo "Число 8 чётное: " . ($isEven(8) ? "Да" : "Нет") . PHP_EOL;
echo "Число 9 чётное: " . ($isEven(9) ? "Да" : "Нет") . PHP_EOL;

echo $greet("Иван") . PHP_EOL;
echo $greet("Анна") . PHP_EOL;

echo "Максимум из 10 и 20: " . $max(10, 20) . PHP_EOL;
echo "Максимум из 15 и 5: " . $max(15, 5) . PHP_EOL;

$double = function ($x) {
    return $x * 2;
};

echo "Классическая функция: " . $double(5);
?>