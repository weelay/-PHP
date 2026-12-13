<?php

$orders = [
    ['id' => 1, 'customer' => 'Иван', 'total' => 1200, 'status' => 'done'],
    ['id' => 2, 'customer' => 'Мария', 'total' => 800, 'status' => 'new'],
    ['id' => 3, 'customer' => 'Пётр', 'total' => 3500, 'status' => 'done'],
    ['id' => 4, 'customer' => 'Анна', 'total' => 600, 'status' => 'cancelled'],
    ['id' => 5, 'customer' => 'Олег', 'total' => 2100, 'status' => 'done'],
];

$doneOrders = array_filter(
    $orders,
    fn($order) => $order['status'] == 'done'
);

$revenue = array_reduce(
    $doneOrders,
    fn($sum, $order) => $sum + $order['total'],
    0
);

echo "Выручка: $revenue руб.\n";

$expensiveOrders = array_filter(
    $orders,
    fn($order) => $order['total'] > 1000
);

$orderNames = array_map(
    fn($order) => "Заказ №" . $order['id'] . " — " .
        $order['total'] . " руб. (" . $order['customer'] . ")",
    $expensiveOrders
);

echo "\nЗаказы дороже 1000 рублей:\n";
echo implode(PHP_EOL, $orderNames);

$sortedOrders = $doneOrders;

usort(
    $sortedOrders,
    fn($a, $b) => $b['total'] <=> $a['total']
);

$mostExpensive = $sortedOrders[0];

echo "\n\nСамый дорогой выполненный заказ:\n";
echo $mostExpensive['customer'] . " — " . $mostExpensive['total'] . " руб.\n";

$customers = array_unique(
    array_map(fn($order) => $order['customer'], $orders)
);

echo "\nКлиенты:\n";
echo implode(", ", $customers);

$totalOrders = count($orders);

$completed = count($doneOrders);

$cancelled = count(array_filter(
    $orders,
    fn($order) => $order['status'] == 'cancelled'
));

echo "\n\nВсего заказов: $totalOrders";
echo "\nВыполнено: $completed";
echo "\nОтменено: $cancelled";
echo "\nСумма выручки: $revenue руб.";

?>