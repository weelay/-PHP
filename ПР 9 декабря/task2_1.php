<?php
declare(strict_types=1);

// Подсчёт символов с поддержкой UTF-8 без обязательного расширения mbstring.
function textLength(string $text): int
{
    return preg_match_all('/./us', $text, $matches) ?: 0;
}

function textCut(string $text, int $length): string
{
    $characters = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
    return implode('', array_slice($characters ?: [], 0, $length));
}

interface NotificationInterface
{
    public const MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface
{
    private string $error = '';

    public function send(string $recipient, string $message): bool
    {
        $this->error = '';

        if (!str_contains($recipient, '@')) {
            $this->error = "некорректный адрес электронной почты";
            return false;
        }

        if (textLength($message) > self::MAX_LENGTH) {
            $this->error = "сообщение длиннее 250 символов";
            return false;
        }

        return true;
    }

    public function getChannelName(): string
    {
        return "Email";
    }

    public function getLastError(): string
    {
        return $this->error;
    }
}

class SmsNotification implements NotificationInterface
{
    private string $error = '';

    public function send(string $recipient, string $message): bool
    {
        $this->error = '';

        if (!str_starts_with($recipient, '+')) {
            $this->error = "номер телефона должен начинаться с +";
            return false;
        }

        if (textLength($message) > 70) {
            $this->error = "SMS длиннее 70 символов";
            return false;
        }

        return true;
    }

    public function getChannelName(): string
    {
        return "SMS";
    }

    public function getLastError(): string
    {
        return $this->error;
    }
}

class PushNotification implements NotificationInterface
{
    private string $lastMessage = '';

    public function send(string $recipient, string $message): bool
    {
        // Push всегда отправляется, длинный текст обрезается до 250 символов.
        $this->lastMessage = textCut($message, self::MAX_LENGTH);
        return true;
    }

    public function getChannelName(): string
    {
        return "Push";
    }

    public function getLastMessage(): string
    {
        return $this->lastMessage;
    }
}

class NotificationService
{
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        foreach ($channels as $channel) {
            if (!$channel instanceof NotificationInterface) {
                echo "Ошибка: передан неизвестный канал.\n";
                continue;
            }

            $success = $channel->send($recipient, $message);
            $result = $success ? "успешно" : "ошибка";

            echo $channel->getChannelName() . ": " . $result;
            if (!$success && method_exists($channel, 'getLastError')) {
                echo " — " . $channel->getLastError();
            }
            echo PHP_EOL;
        }
    }
}

$channels = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification()
];

$service = new NotificationService();

echo "Отправка короткого сообщения на email:\n";
$service->sendAll($channels, "student@mail.com", "Здравствуйте! Это тестовое сообщение.");

echo "\nОтправка слишком длинного сообщения на номер телефона:\n";
$longMessage = str_repeat("Тестовое сообщение. ", 6);
$service->sendAll($channels, "+79990000000", $longMessage);
