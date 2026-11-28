<?php

namespace tqt97\Command\Conceptual;

/**
 * Design Pattern Command.
 * Mục đích: Đóng gói yêu cầu thành đối tượng để có thể truyền đi, xếp hàng hoặc hoàn tác.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Interface Command khai báo phương thức thực thi command.
 */
interface Command
{
    public function execute(): void;
}

/**
 * Một số command có thể tự thực hiện thao tác đơn giản.
 */
class SimpleCommand implements Command
{
    private $payload;

    public function __construct(string $payload)
    {
        $this->payload = $payload;
    }


    public function execute(): void
    {
        echo "SimpleCommand: Tôi có thể làm việc đơn giản như in (" . $this->payload . ")\n";
    }
}

/**
 * Command cũng có thể ủy quyền thao tác phức tạp hơn cho đối tượng khác, gọi là receiver.
 */
class ComplexCommand implements Command
{
    /**
     * @var Receiver
     */
    private $receiver;

    /**
     * Dữ liệu ngữ cảnh cần thiết để gọi các phương thức của receiver.
     */
    private $a;

    private $b;

    /**
     * Command phức tạp có thể nhận một hoặc nhiều receiver cùng dữ liệu ngữ cảnh qua constructor.
     */
    public function __construct(Receiver $receiver, string $a, string $b)
    {
        $this->receiver = $receiver;
        $this->a = $a;
        $this->b = $b;
    }

    /**
     * Command có thể gọi các phương thức bất kỳ của receiver.
     */
    public function execute(): void
    {
        echo "ComplexCommand: Tác vụ phức tạp nên do một Receiver object xử lý.\n";
        $this->receiver->doSomething($this->a);
        $this->receiver->doSomethingElse($this->b);
    }
}

/**
 * Receiver chứa logic nghiệp vụ quan trọng và biết cách thực hiện các thao tác cần thiết cho một yêu cầu. Thực tế, lớp nào cũng có thể đóng vai trò receiver.
 */
class Receiver
{
    public function doSomething(string $a): void
    {
        echo "Receiver: Đang xử lý (" . $a . ".)\n";
    }

    public function doSomethingElse(string $b): void
    {
        echo "Receiver: Cũng đang xử lý (" . $b . ".)\n";
    }
}

/**
 * Invoker được liên kết với một hoặc nhiều command và gửi yêu cầu đến command.
 */
class Invoker
{
    /**
     * @var Command
     */
    private $onStart;

    /**
     * @var Command
     */
    private $onFinish;

    /**
     * Khởi tạo các command.
     */
    public function setOnStart(Command $command): void
    {
        $this->onStart = $command;
    }

    public function setOnFinish(Command $command): void
    {
        $this->onFinish = $command;
    }

    /**
     * Invoker không phụ thuộc vào lớp command hay receiver cụ thể. Nó chuyển yêu cầu gián tiếp đến receiver bằng cách thực thi command.
     */
    public function doSomethingImportant(): void
    {
        echo "Invoker: Có ai muốn tôi làm việc gì trước khi bắt đầu không?\n";
        if ($this->onStart instanceof Command) {
            $this->onStart->execute();
        }

        echo "Invoker: ...đang thực hiện việc rất quan trọng...\n";

        echo "Invoker: Có ai muốn tôi làm việc gì sau khi hoàn tất không?\n";
        if ($this->onFinish instanceof Command) {
            $this->onFinish->execute();
        }
    }
}

/**
 * Client code có thể cấu hình Invoker với command bất kỳ.
 */
$invoker = new Invoker();
$invoker->setOnStart(new SimpleCommand("Chào!"));
$receiver = new Receiver();
$invoker->setOnFinish(new ComplexCommand($receiver, "Gửi email", "Lưu báo cáo"));

$invoker->doSomethingImportant();
