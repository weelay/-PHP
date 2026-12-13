<?php
class Config {
    private static array $settings = [];

    public static function set(string $key, mixed $value): void {
        self::$settings[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed {
        return self::$settings[$key] ?? $default;
    }

    public static function all(): array {
        return self::$settings;
    }

    public static function remove(string $key): void {
        unset(self::$settings[$key]);
    }
}

Config::set("site_name", "Мой сайт");
Config::set("language", "ru");
Config::set("admin_email", "admin@example.com");

echo "Название сайта: " . Config::get("site_name") . PHP_EOL;
echo "Несуществующая настройка: " . Config::get("theme", "светлая") . PHP_EOL;

Config::remove("language");

echo "Все настройки после удаления:\n";
foreach (Config::all() as $key => $value) {
    echo $key . ": " . $value . PHP_EOL;
}
?>
