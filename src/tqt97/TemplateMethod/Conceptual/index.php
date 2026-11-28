<?php

namespace tqt97\TemplateMethod\Conceptual;

/**
 * Design Pattern Template Method.
 * Mục đích: Định nghĩa khung thuật toán ở lớp cha và cho phép lớp con tùy chỉnh một số bước.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Abstract Class định nghĩa Template Method chứa khung thuật toán, thường gồm lời gọi đến các primitive operation trừu tượng. Concrete subclass triển khai các thao tác đó nhưng giữ nguyên Template Method.
 */
abstract class AbstractClass
{
    /**
     * Template Method định nghĩa khung thuật toán.
     */
    final public function templateMethod(): void
    {
        $this->baseOperation1();
        $this->requiredOperations1();
        $this->baseOperation2();
        $this->hook1();
        $this->requiredOperation2();
        $this->baseOperation3();
        $this->hook2();
    }

    /**
     * Các thao tác này đã có triển khai.
     */
    protected function baseOperation1(): void
    {
        echo "AbstractClass: Tôi thực hiện phần lớn công việc\n";
    }

    protected function baseOperation2(): void
    {
        echo "AbstractClass: Nhưng tôi cho phép subclass ghi đè một số thao tác\n";
    }

    protected function baseOperation3(): void
    {
        echo "AbstractClass: Dù sao tôi vẫn thực hiện phần lớn công việc\n";
    }

    /**
     * Các thao tác này phải được triển khai trong lớp con.
     */
    abstract protected function requiredOperations1(): void;

    abstract protected function requiredOperation2(): void;

    /**
     * Đây là hook. Lớp con có thể ghi đè nhưng không bắt buộc vì hook đã có triển khai mặc định rỗng. Hook tạo thêm điểm mở rộng tại các bước quan trọng của thuật toán.
     */
    protected function hook1(): void
    {
    }

    protected function hook2(): void
    {
    }
}

/**
 * Concrete class phải triển khai mọi thao tác trừu tượng của lớp cơ sở. Chúng cũng có thể ghi đè một số thao tác đã có triển khai mặc định.
 */
class ConcreteClass1 extends AbstractClass
{
    protected function requiredOperations1(): void
    {
        echo "ConcreteClass1: Đã triển khai Operation1\n";
    }

    protected function requiredOperation2(): void
    {
        echo "ConcreteClass1: Đã triển khai Operation2\n";
    }
}

/**
 * Thông thường Concrete class chỉ ghi đè một phần thao tác của lớp cơ sở.
 */
class ConcreteClass2 extends AbstractClass
{
    protected function requiredOperations1(): void
    {
        echo "ConcreteClass2: Đã triển khai Operation1\n";
    }

    protected function requiredOperation2(): void
    {
        echo "ConcreteClass2: Đã triển khai Operation2\n";
    }

    protected function hook1(): void
    {
        echo "ConcreteClass2: Đã ghi đè Hook1\n";
    }
}

/**
 * Client code gọi Template Method để chạy thuật toán. Nó không cần biết lớp cụ thể của object miễn là làm việc với object qua interface của lớp cơ sở.
 */
function clientCode(AbstractClass $class)
{
    // ...
    $class->templateMethod();
    // ...
}

echo "Cùng client code có thể làm việc với các lớp con khác nhau:\n";
clientCode(new ConcreteClass1());
echo "\n";

echo "Cùng client code có thể làm việc với các lớp con khác nhau:\n";
clientCode(new ConcreteClass2());
