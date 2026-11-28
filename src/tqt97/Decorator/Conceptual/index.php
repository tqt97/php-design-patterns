<?php

namespace tqt97\Decorator\Conceptual;

/**
 * Design Pattern Decorator.
 * Mục đích: Bổ sung hành vi cho đối tượng bằng cách bọc nó trong các đối tượng khác có cùng giao diện.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Interface Component cơ sở định nghĩa các thao tác mà Decorator có thể thay đổi.
 */
interface Component
{
    public function operation(): string;
}

/**
 * Concrete Component cung cấp triển khai mặc định cho các thao tác. Có thể có nhiều biến thể.
 */
class ConcreteComponent implements Component
{
    public function operation(): string
    {
        return "ConcreteComponent";
    }
}

/**
 * Lớp Decorator cơ sở dùng cùng interface với các component khác. Nó định nghĩa cách bọc cho mọi Concrete Decorator, thường gồm trường lưu component được bọc và cách khởi tạo trường đó.
 */
class Decorator implements Component
{
    /**
     * @var Component
     */
    protected $component;

    public function __construct(Component $component)
    {
        $this->component = $component;
    }

    /**
     * Decorator ủy quyền toàn bộ công việc cho component được bọc.
     */
    public function operation(): string
    {
        return $this->component->operation();
    }
}

/**
 * Concrete Decorator gọi đối tượng được bọc rồi thay đổi kết quả theo một cách nào đó.
 */
class ConcreteDecoratorA extends Decorator
{
    /**
     * Decorator có thể gọi triển khai của lớp cha thay vì gọi trực tiếp đối tượng được bọc. Cách này giúp mở rộng Decorator dễ hơn.
     */
    public function operation(): string
    {
        return "ConcreteDecoratorA(" . parent::operation() . ")";
    }
}

/**
 * Decorator có thể thực hiện hành vi trước hoặc sau khi gọi đối tượng được bọc.
 */
class ConcreteDecoratorB extends Decorator
{
    public function operation(): string
    {
        return "ConcreteDecoratorB(" . parent::operation() . ")";
    }
}

/**
 * Client code làm việc với mọi đối tượng qua interface Component, nên không phụ thuộc vào lớp component cụ thể.
 */
function clientCode(Component $component)
{
    // ...

    echo "RESULT: " . $component->operation();

    // ...
}

/**
 * Nhờ vậy, client code hỗ trợ component đơn giản...
 */
$simple = new ConcreteComponent();
echo "Client: Tôi có một component đơn giản:\n";
clientCode($simple);
echo "\n\n";

/**
 * ...và component đã được trang trí. Decorator có thể bọc component đơn giản hoặc một Decorator khác.
 */
$decorator1 = new ConcreteDecoratorA($simple);
$decorator2 = new ConcreteDecoratorB($decorator1);
echo "Client: Bây giờ tôi có một component đã được Decorator:\n";
clientCode($decorator2);
