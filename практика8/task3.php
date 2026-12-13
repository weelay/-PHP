<?php
class Employee {
    protected string $name;
    protected float $salary;

    public function __construct(string $name, float $salary) {
        $this->name = $name;
        $this->salary = $salary;
    }

    public function getInfo(): string {
        return "Сотрудник: " . $this->name . ", зарплата: " . $this->salary . " руб.";
    }
}

class Manager extends Employee {
    private string $department;

    public function __construct(string $name, float $salary, string $department) {
        parent::__construct($name, $salary);
        $this->department = $department;
    }

    public function getInfo(): string {
        return parent::getInfo() . ", отдел: " . $this->department;
    }

    public function __destruct() {
        echo "Менеджер " . $this->name . " освобождён от должности.\n";
    }
}

$employees = [
    new Employee("Иван", 45000),
    new Manager("Анна", 65000, "Продажи"),
    new Manager("Пётр", 70000, "Разработка")
];

foreach ($employees as $employee) {
    echo $employee->getInfo() . PHP_EOL;
}

echo "\nВ массиве находятся разные классы, но у каждого вызывается getInfo().\n";
echo "Это пример полиморфизма: один метод работает по-разному для разных объектов.\n";
?>
