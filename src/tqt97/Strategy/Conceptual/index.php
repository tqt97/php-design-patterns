<?php

namespace tqt97\Strategy\Conceptual;

/**
 * Design Pattern Strategy.
 * Mục đích: Đóng gói các thuật toán thành những lớp riêng để có thể thay thế lẫn nhau.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Context định nghĩa interface mà client sử dụng.
 */
class Context
{
    /**
     * @var Strategy Context giữ tham chiếu đến một Strategy nhưng không cần biết lớp cụ thể. Nó làm việc với mọi chiến lược qua interface Strategy.
     */
    private $strategy;

    /**
     * Context thường nhận Strategy qua constructor và có thể cung cấp setter để thay đổi khi chương trình chạy.
     */
    public function __construct(Strategy $strategy)
    {
        $this->strategy = $strategy;
    }

    /**
     * Context thường cho phép thay Strategy object trong lúc chạy.
     */
    public function setStrategy(Strategy $strategy)
    {
        $this->strategy = $strategy;
    }

    /**
     * Context ủy quyền một phần công việc cho Strategy thay vì tự triển khai nhiều phiên bản thuật toán.
     */
    public function doSomeBusinessLogic(): void
    {
        // ...

        echo "Context: Đang sắp xếp dữ liệu bằng Strategy.\n";
        $result = $this->strategy->doAlgorithm(["a", "b", "c", "d", "e"]);
        echo implode(",", $result) . "\n";

        // ...
    }
}

/**
 * Interface Strategy khai báo các thao tác chung cho mọi phiên bản được hỗ trợ của một thuật toán. Context dùng interface này để gọi thuật toán do Concrete Strategy định nghĩa.
 */
interface Strategy
{
    public function doAlgorithm(array $data): array;
}

/**
 * Concrete Strategy triển khai thuật toán theo interface Strategy cơ sở. Interface này giúp chúng có thể thay thế lẫn nhau trong Context.
 */
class ConcreteStrategyA implements Strategy
{
    public function doAlgorithm(array $data): array
    {
        sort($data);

        return $data;
    }
}

class ConcreteStrategyB implements Strategy
{
    public function doAlgorithm(array $data): array
    {
        rsort($data);

        return $data;
    }
}

/**
 * Client code chọn Concrete Strategy rồi truyền nó cho Context. Client cần hiểu điểm khác nhau giữa các Strategy để chọn đúng.
 */
$context = new Context(new ConcreteStrategyA());
echo "Client: Strategy được đặt thành sắp xếp xuôi.\n";
$context->doSomeBusinessLogic();

echo "\n";

echo "Client: Strategy được đặt thành sắp xếp ngược.\n";
$context->setStrategy(new ConcreteStrategyB());
$context->doSomeBusinessLogic();
