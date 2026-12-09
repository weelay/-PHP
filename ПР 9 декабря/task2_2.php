<?php
declare(strict_types=1);

function textLength(string $text): int
{
    return preg_match_all('/./us', $text, $matches) ?: 0;
}

interface ValidatorInterface
{
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private int $minLength) {}

    public function validate(mixed $value): bool
    {
        $this->error = '';

        if (!is_string($value) || textLength($value) < $this->minLength) {
            $this->error = "строка должна содержать минимум {$this->minLength} символов";
            return false;
        }

        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return "Проверка минимальной длины";
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(
        private float $min,
        private float $max
    ) {}

    public function validate(mixed $value): bool
    {
        $this->error = '';

        if (!is_numeric($value) || (float)$value < $this->min || (float)$value > $this->max) {
            $this->error = "число должно быть в диапазоне {$this->min}–{$this->max}";
            return false;
        }

        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return "Проверка диапазона";
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function validate(mixed $value): bool
    {
        $this->error = '';

        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->error = "указан некорректный адрес электронной почты";
            return false;
        }

        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return "Проверка email";
    }
}

function runValidation(array $validators, mixed $value): bool
{
    $allValid = true;

    foreach ($validators as $validator) {
        if (!$validator instanceof ValidatorInterface || !$validator instanceof NamedInterface) {
            throw new InvalidArgumentException("Все элементы должны быть валидаторами.");
        }

        $valid = $validator->validate($value);
        echo $validator->getName() . ": ";

        if ($valid) {
            echo "успешно\n";
        } else {
            echo "ошибка — " . $validator->getErrorMessage() . "\n";
            $allValid = false;
        }
    }

    return $allValid;
}

echo "Проверка логина:\n";
runValidation([new MinLengthValidator(5)], "nikita");
runValidation([new MinLengthValidator(5)], "nik");

echo "\nПроверка возраста:\n";
runValidation([new RangeValidator(18, 99)], 25);
runValidation([new RangeValidator(18, 99)], 15);

echo "\nПроверка адреса почты:\n";
runValidation([new EmailValidator()], "student@mail.com");
runValidation([new EmailValidator()], "student.mail.com");
