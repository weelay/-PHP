<?php
class BaseModel {
    protected static string $table = "base";

    public static function getTable(): string {
        return static::$table;
    }
}

class User extends BaseModel {
    protected static string $table = "users";
}

class Order extends BaseModel {
    protected static string $table = "orders";
}

echo "Таблица User: " . User::getTable() . PHP_EOL;
echo "Таблица Order: " . Order::getTable() . PHP_EOL;
echo "Таблица BaseModel: " . BaseModel::getTable() . PHP_EOL;

?>
