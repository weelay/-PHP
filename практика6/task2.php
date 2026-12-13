<?php
interface Loggable {
    public function log(string $message): void;
    public function getLogs(): array;
}

interface Storable {
    public function save(): bool;
    public function load(int $id): mixed;
}

class Article implements Loggable, Storable {
    private array $logs = [];

    public function __construct(private string $title, private string $text) {}

    public function log(string $message): void {
        $this->logs[] = $message;
    }

    public function getLogs(): array {
        return $this->logs;
    }

    public function save(): bool {
        $this->log("Статья сохранена");
        return true;
    }

    public function load(int $id): mixed {
        $this->log("Загружена статья с ID " . $id);
        return ["title" => $this->title, "text" => $this->text];
    }
}

function process(Storable $item): void {
    $item->save();
}

$article = new Article("Моя статья", "Текст статьи");
process($article);
$data = $article->load(1);

echo "Название: " . $data["title"] . PHP_EOL;
echo "Текст: " . $data["text"] . PHP_EOL;
echo "Журнал:\n";
foreach ($article->getLogs() as $log) {
    echo $log . PHP_EOL;
}
