<?php

namespace tqt97\ChainOfResponsibility\Conceptual;

/**
 * Design Pattern Chain of Responsibility.
 * Mục đích: Chuyển yêu cầu qua chuỗi bộ xử lý; mỗi bộ xử lý có thể xử lý hoặc chuyển tiếp yêu cầu.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Interface Handler khai báo phương thức tạo chuỗi handler và phương thức xử lý yêu cầu.
 */
interface Handler
{
    public function setNext(Handler $handler): Handler;

    public function handle(string $request): ?string;
}

/**
 * Có thể triển khai hành vi chuyển tiếp mặc định trong lớp handler cơ sở.
 */
abstract class AbstractHandler implements Handler
{
    /**
     * @var Handler
     */
    private $nextHandler;

    public function setNext(Handler $handler): Handler
    {
        $this->nextHandler = $handler;
        // Trả về handler ở đây giúp nối các handler thuận tiện như ví dụ bên dưới:
        // Ta có thể nối các handler như sau:
        // $monkey->setNext($squirrel)->setNext($dog);
        return $handler;
    }

    public function handle(string $request): ?string
    {
        if ($this->nextHandler) {
            return $this->nextHandler->handle($request);
        }

        return null;
    }
}

/**
 * Mỗi Concrete Handler xử lý yêu cầu hoặc chuyển nó cho handler tiếp theo trong chuỗi.
 */
class MonkeyHandler extends AbstractHandler
{
    public function handle(string $request): ?string
    {
        if ($request === "Chuối") {
            return "Monkey: Tôi sẽ ăn " . $request . ".\n";
        } else {
            return parent::handle($request);
        }
    }
}

class SquirrelHandler extends AbstractHandler
{
    public function handle(string $request): ?string
    {
        if ($request === "Hạt") {
            return "Squirrel: Tôi sẽ ăn " . $request . ".\n";
        } else {
            return parent::handle($request);
        }
    }
}

class DogHandler extends AbstractHandler
{
    public function handle(string $request): ?string
    {
        if ($request === "MeatBall") {
            return "Dog: Tôi sẽ ăn " . $request . ".\n";
        } else {
            return parent::handle($request);
        }
    }
}

/**
 * Client code thường chỉ cần làm việc với một handler và nhiều khi không biết handler đó thuộc một chuỗi.
 */
function clientCode(Handler $handler)
{
    foreach (["Hạt", "Chuối", "Tách cà phê"] as $food) {
        echo "Client: Ai muốn ăn " . $food . "?\n";
        $result = $handler->handle($food);
        if ($result) {
            echo "  " . $result;
        } else {
            echo "  " . $food . " vẫn chưa được xử lý.\n";
        }
    }
}

/**
 * Phần còn lại của client code tạo chuỗi thực tế.
 */
$monkey = new MonkeyHandler();
$squirrel = new SquirrelHandler();
$dog = new DogHandler();

$monkey->setNext($squirrel)->setNext($dog);

/**
 * Client có thể gửi yêu cầu đến bất kỳ handler nào, không chỉ handler đầu tiên trong chuỗi.
 */
echo "Chain: Monkey > Squirrel > Dog\n\n";
clientCode($monkey);
echo "\n";

echo "Subchain: Squirrel > Dog\n\n";
clientCode($squirrel);
