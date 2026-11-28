<?php

namespace tqt97\Bridge\Conceptual;

/**
 * Design Pattern Bridge.
 * Mục đích: Tách phần trừu tượng khỏi phần triển khai để hai hệ phân cấp có thể phát triển độc lập.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Abstraction định nghĩa interface cho phần điều khiển trong hai hệ phân cấp lớp. Nó giữ tham chiếu đến một đối tượng Implementation và ủy quyền công việc thực tế cho đối tượng đó.
 */
class Abstraction
{
    /**
     * @var Implementation
     */
    protected $implementation;

    public function __construct(Implementation $implementation)
    {
        $this->implementation = $implementation;
    }

    public function operation(): string
    {
        return "Abstraction: Thao tác cơ bản với:\n" .
            $this->implementation->operationImplementation();
    }
}

/**
 * Có thể mở rộng Abstraction mà không cần thay đổi các lớp Implementation.
 */
class ExtendedAbstraction extends Abstraction
{
    public function operation(): string
    {
        return "ExtendedAbstraction: Thao tác mở rộng với:\n" .
            $this->implementation->operationImplementation();
    }
}

/**
 * Implementation định nghĩa interface cho mọi lớp triển khai. Interface này không cần trùng với Abstraction; hai interface có thể hoàn toàn khác nhau. Implementation thường cung cấp thao tác cơ bản, còn Abstraction định nghĩa thao tác cấp cao dựa trên chúng.
 */
interface Implementation
{
    public function operationImplementation(): string;
}

/**
 * Mỗi Concrete Implementation tương ứng với một nền tảng cụ thể và triển khai interface Implementation bằng API của nền tảng đó.
 */
class ConcreteImplementationA implements Implementation
{
    public function operationImplementation(): string
    {
        return "ConcreteImplementationA: Đây là kết quả trên nền tảng A.\n";
    }
}

class ConcreteImplementationB implements Implementation
{
    public function operationImplementation(): string
    {
        return "ConcreteImplementationB: Đây là kết quả trên nền tảng B.\n";
    }
}

/**
 * Sau giai đoạn khởi tạo, khi Abstraction được liên kết với một Implementation cụ thể, client code chỉ nên phụ thuộc vào Abstraction. Nhờ vậy, client code dùng được mọi tổ hợp Abstraction và Implementation.
 */
function clientCode(Abstraction $abstraction)
{
    // ...

    echo $abstraction->operation();

    // ...
}

/**
 * Client code có thể làm việc với mọi tổ hợp Abstraction và Implementation đã cấu hình sẵn.
 */
$implementation = new ConcreteImplementationA();
$abstraction = new Abstraction($implementation);
clientCode($abstraction);

echo "\n";

$implementation = new ConcreteImplementationB();
$abstraction = new ExtendedAbstraction($implementation);
clientCode($abstraction);
