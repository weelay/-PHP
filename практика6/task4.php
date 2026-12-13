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

trait JsonExporter {
    public function describe(): string {
        return json_encode(get_object_vars($this), JSON_UNESCAPED_UNICODE);
    }
}

trait XmlExporter {
    public function describe(): string {
        $xml = "<object>";
        foreach (get_object_vars($this) as $key => $value) {
            $xml .= "<" . $key . ">" . htmlspecialchars((string)$value) . "</" . $key . ">";
        }
        return $xml . "</object>";
    }
}

class Report {
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }

    public function __construct(private string $title, private string $text) {}
}

trait CrudOperations {
    use Loggable;

    public function create(): void { $this->log("Объект создан"); }
    public function update(): void { $this->log("Объект обновлён"); }
    public function delete(): void { $this->log("Объект удалён"); }
}

class Product {
    use CrudOperations;
    public function __construct(private string $name) {}
}

$report = new Report("Отчёт", "Данные отчёта");
echo "JSON: " . $report->describe() . PHP_EOL;
echo "XML: " . htmlspecialchars($report->describeAsXml()) . PHP_EOL;

$product = new Product("Телефон");
$product->create();
$product->update();
$product->delete();
echo "Логи товара:\n";
$product->printLogs();
