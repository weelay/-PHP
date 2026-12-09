<?php
declare(strict_types=1);


trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        $result = '';
        foreach ($data as $item) {
            $result .= '<p>' . htmlspecialchars((string)$item, ENT_QUOTES, 'UTF-8') . '</p>';
        }
        return $result;
    }

    public function getFormat(): string
    {
        return "HTML";
    }
}

trait PlainRenderTrait
{
    public function render(array $data): string
    {
        return implode(PHP_EOL, array_map(
            static fn($item): string => (string)$item,
            $data
        ));
    }

    public function getFormat(): string
    {
        return "Plain text";
    }
}

trait IdentifiableTrait
{
    abstract public function getId(): int;

    public function getLabel(): string
    {
        return "Объект #" . $this->getId();
    }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        // Без insteadof PHP не сможет выбрать один из двух методов render()
        // и getFormat(), потому что оба трейта объявляют методы с одинаковыми именами.
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        // Метод трейта делаем приватным, чтобы снаружи его нельзя было вызвать напрямую.
        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function printLabel(): string
    {
        return $this->getLabel();
    }
}

$document = new Document(12);
$data = ["Первый абзац", "Второй абзац"];

echo "HTML:\n";
echo $document->render($data) . PHP_EOL;

echo "\nОбычный текст:\n";
echo $document->renderPlain($data) . PHP_EOL;

echo "\nФорматы:\n";
echo $document->getFormat() . PHP_EOL;
echo $document->getPlainFormat() . PHP_EOL;

echo "\nИдентификатор: " . $document->getId() . PHP_EOL;
echo "Метка: " . $document->printLabel() . PHP_EOL;

// Трейт может объявлять абстрактный метод, чтобы потребовать от подключившего
// его класса предоставить нужную реализацию. Сам трейт не создаёт объект,
// а его методы становятся частью класса, который его подключает.
