<?php
class User {
    public string $login;
    public string $password;
    public string $email;

    public function __construct(string $login, string $password, string $email) {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
    }

    public function showInfo(): void {
        echo "Логин: " . $this->login . PHP_EOL;
        echo "Пароль: " . str_repeat("*", strlen($this->password)) . PHP_EOL;
        echo "Email: " . $this->email . PHP_EOL;
    }

    public function __destruct() {
        echo "Пользователь " . $this->login . " удалён из системы.\n";
    }
}

$user1 = new User("ivan_petrov", "12345", "ivan@example.com");
$user2 = new User("anna_smirnova", "qwerty", "anna@example.com");

echo "<b>Первый пользователь:\n";
$user1->showInfo();

echo "<b>Второй пользователь:\n";
$user2->showInfo();

echo "Удаляем первого пользователя:\n";
unset($user1);

echo "\nКонец скрипта. Оставшийся объект будет уничтожен автоматически.\n";
?>
