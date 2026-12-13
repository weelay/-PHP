<?php
trait Loggable {
    private array $logs = [];

    public function log(string $message): void {
        $this->logs[] = date("Y-m-d H:i:s") . " — " . $message;
    }

    public function printLogs(): void {
        foreach ($this->logs as $log) {
            echo $log . PHP_EOL;
        }
    }
}

trait Timestampable {
    private string $createdAt;

    public function setCreatedAt(): void {
        $this->createdAt = date("Y-m-d H:i:s");
    }

    public function getCreatedAt(): string {
        return $this->createdAt;
    }
}

class Order {
    use Loggable, Timestampable;

    public function __construct(private string $item) {
        $this->setCreatedAt();
        $this->log("Создан заказ: " . $item);
    }
}

class User {
    use Loggable;

    public function __construct(private string $name) {
        $this->log("Создан пользователь: " . $name);
    }
}

$order = new Order("Ноутбук");
$user = new User("Иван");

echo "Время создания заказа: " . $order->getCreatedAt() . PHP_EOL;
echo "Логи заказа:\n";
$order->printLogs();
echo "<hr>Логи пользователя:\n";
$user->printLogs();
