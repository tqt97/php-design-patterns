<?php

namespace tqt97\Memento\Practical;

/**
 * Design Pattern Memento.
 * Ví dụ: Lưu phiên bản tài liệu để hỗ trợ hoàn tác chỉnh sửa.
 */
class TextDocument
{
    private $content;

    public function __construct(string $content)
    {
        $this->content = $content;
    }

    public function append(string $text): void
    {
        $this->content .= $text;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function save(): DocumentMemento
    {
        return new ConcreteDocumentMemento($this->content);
    }

    public function restore(DocumentMemento $memento): void
    {
        if (!$memento instanceof RestorableDocumentMemento) {
            throw new \InvalidArgumentException('Memento không thể khôi phục tài liệu này.');
        }

        $this->content = $memento->getState();
    }
}

interface DocumentMemento
{
    public function getName(): string;
}

/**
 * Contract khôi phục tách khỏi metadata mà DocumentHistory cần. PHP interface không phải ranh giới bảo mật; đây là cách làm rõ trách nhiệm trong API mẫu.
 */
interface RestorableDocumentMemento extends DocumentMemento
{
    public function getState(): string;
}

class ConcreteDocumentMemento implements RestorableDocumentMemento
{
    private $state;

    private $createdAt;

    public function __construct(string $state)
    {
        $this->state = $state;
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function getName(): string
    {
        return 'Snapshot lúc ' . $this->createdAt;
    }
}

class DocumentHistory
{
    private $mementos = [];

    public function backup(TextDocument $document): void
    {
        $this->mementos[] = $document->save();
        echo 'DocumentHistory: Đã lưu phiên bản: "' . $document->getContent() . "\".\n";
    }

    public function undo(TextDocument $document): void
    {
        if (count($this->mementos) === 0) {
            echo "DocumentHistory: Không có phiên bản nào để khôi phục.\n";
            return;
        }

        $memento = array_pop($this->mementos);
        $document->restore($memento);
        echo 'DocumentHistory: Đã khôi phục phiên bản: "' . $memento->getName() . "\".\n";
    }
}

// Client code lưu bản nháp trước khi tiếp tục chỉnh sửa tài liệu.
$document = new TextDocument('Bản nháp');
$history = new DocumentHistory();

echo 'Nội dung ban đầu: ' . $document->getContent() . "\n";
$history->backup($document);
$document->append(' đã được chỉnh sửa');
echo 'Nội dung sau chỉnh sửa: ' . $document->getContent() . "\n";

$history->undo($document);
echo 'Nội dung sau khi hoàn tác: ' . $document->getContent() . "\n";
