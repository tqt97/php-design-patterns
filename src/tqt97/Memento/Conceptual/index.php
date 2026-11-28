<?php

namespace tqt97\Memento\Conceptual;

/**
 * Design Pattern Memento.
 * Mục đích: Lưu và khôi phục trạng thái trước đó của một đối tượng mà không để lộ cấu trúc nội bộ.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Originator giữ trạng thái quan trọng có thể thay đổi theo thời gian. Nó cung cấp phương thức lưu trạng thái vào Memento và khôi phục trạng thái từ Memento.
 */
class Originator
{
    /**
     * @var string Để đơn giản, trạng thái của Originator được lưu trong một biến.
     */
    private $state;

    public function __construct(string $state)
    {
        $this->state = $state;
        echo "Originator: Trạng thái ban đầu: {$this->state}\n";
    }

    /**
     * Logic nghiệp vụ của Originator có thể làm thay đổi trạng thái nội bộ. Vì vậy, client nên sao lưu trạng thái bằng save() trước khi gọi các phương thức nghiệp vụ.
     */
    public function doSomething(): void
    {
        echo "Originator: Tôi đang thực hiện một việc quan trọng.\n";
        $this->state = $this->generateRandomString(30);
        echo "Originator: trạng thái đã đổi thành: {$this->state}\n";
    }

    private function generateRandomString(int $length = 10): string
    {
        return substr(
            str_shuffle(
                str_repeat(
                    $x = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ',
                    ceil($length / strlen($x))
                )
            ),
            1,
            $length,
        );
    }

    /**
     * Lưu trạng thái hiện tại vào Memento.
     */
    public function save(): Memento
    {
        return new ConcreteMemento($this->state);
    }

    /**
     * Khôi phục trạng thái Originator từ Memento.
     */
    public function restore(Memento $memento): void
    {
        if (!$memento instanceof OriginatorMemento) {
            throw new \InvalidArgumentException('Memento không thể khôi phục trạng thái Originator này.');
        }

        $this->state = $memento->getState();
        echo "Originator: Trạng thái đã đổi thành: {$this->state}\n";
    }
}

/**
 * Interface Memento cho phép lấy metadata như ngày tạo hoặc tên nhưng không để lộ trạng thái của Originator.
 */
interface Memento
{
    public function getName(): string;

    public function getDate(): string;
}

/**
 * Contract tách riêng thao tác khôi phục khỏi metadata mà Caretaker dùng. Đây là ranh giới API theo thiết kế, không phải cơ chế bảo mật của PHP.
 */
interface OriginatorMemento extends Memento
{
    public function getState(): string;
}

/**
 * Concrete Memento cung cấp hạ tầng lưu trạng thái của Originator.
 */
class ConcreteMemento implements OriginatorMemento
{
    private $state;

    private $date;

    public function __construct(string $state)
    {
        $this->state = $state;
        $this->date = date('Y-m-d H:i:s');
    }

    /**
     * Originator gọi phương thức này khi khôi phục trạng thái.
     */
    public function getState(): string
    {
        return $this->state;
    }

    /**
     * Caretaker dùng các phương thức còn lại để hiển thị metadata.
     */
    public function getName(): string
    {
        return 'Snapshot lúc ' . $this->date;
    }

    public function getDate(): string
    {
        return $this->date;
    }
}

/**
 * Caretaker không phụ thuộc vào Concrete Memento nên không thể truy cập trạng thái Originator lưu bên trong Memento. Nó làm việc với mọi Memento qua interface cơ sở.
 */
class Caretaker
{
    /**
     * @var Memento[]
     */
    private $mementos = [];

    /**
     * @var Originator
     */
    private $originator;

    public function __construct(Originator $originator)
    {
        $this->originator = $originator;
    }

    public function backup(): void
    {
        echo "\nCaretaker: Đang lưu trạng thái Originator...\n";
        $this->mementos[] = $this->originator->save();
    }

    public function undo(): void
    {
        if (!count($this->mementos)) {
            return;
        }
        $memento = array_pop($this->mementos);

        echo "Caretaker: Đang khôi phục trạng thái về: " . $memento->getName() . "\n";
        try {
            $this->originator->restore($memento);
        } catch (\Exception $e) {
            $this->undo();
        }
    }

    public function showHistory(): void
    {
        echo "Caretaker: Danh sách Memento:\n";
        foreach ($this->mementos as $memento) {
            echo $memento->getName() . "\n";
        }
    }
}

/**
 * Client code.
 */
$originator = new Originator("Super-duper-super-puper-super.");
$caretaker = new Caretaker($originator);

$caretaker->backup();
$originator->doSomething();

$caretaker->backup();
$originator->doSomething();

$caretaker->backup();
$originator->doSomething();

echo "\n";
$caretaker->showHistory();

echo "\nClient: Bây giờ hãy rollback!\n\n";
$caretaker->undo();

echo "\nClient: Thêm một lần nữa!\n\n";
$caretaker->undo();
