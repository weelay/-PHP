<?php
declare(strict_types=1);

trait DiscountableTrait
{
    protected float $discountPercent = 0.0;

    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException("Скидка должна быть от 0 до 90%.");
        }

        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            "Скидка %.0f%%: %.2f руб. → %.2f руб.",
            $this->discountPercent,
            $this->getBasePrice(),
            $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(private float $price) {}

    public function getBasePrice(): float
    {
        return $this->price;
    }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(
        private float $monthlyPrice,
        private int $months
    ) {}

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }
}

$course = new Course(1000);
$course->setDiscount(15);
echo "Курс: " . $course->getDiscountInfo() . PHP_EOL;

$subscription = new Subscription(500, 6);
$subscription->setDiscount(20);
echo "Подписка: " . $subscription->getDiscountInfo() . PHP_EOL;

echo "\nПроверка неверной скидки:\n";
try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $exception) {
    echo "Ошибка: " . $exception->getMessage() . PHP_EOL;
}

echo "\nПроверка использования трейта:\n";
var_export(class_uses($course));
echo PHP_EOL;
var_export(class_uses($subscription));
echo PHP_EOL;
