<?php

namespace tqt97\Visitor\Conceptual;

/**
 * Design Pattern Visitor.
 * Mục đích: Tách các thuật toán khỏi cấu trúc đối tượng mà chúng thao tác.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Interface Component khai báo phương thức accept nhận interface Visitor cơ sở làm đối số.
 */
interface Component
{
    public function accept(Visitor $visitor): void;
}

/**
 * Mỗi Concrete Component phải triển khai accept để gọi phương thức Visitor tương ứng với lớp của component đó.
 */
class ConcreteComponentA implements Component
{
    /**
     * Ở đây gọi visitConcreteComponentA, khớp với tên lớp hiện tại. Nhờ vậy Visitor biết lớp component mà nó đang xử lý.
     */
    public function accept(Visitor $visitor): void
    {
        $visitor->visitConcreteComponentA($this);
    }

    /**
     * Concrete Component có thể có phương thức riêng không nằm trong lớp cơ sở hay interface. Visitor vẫn gọi được vì nó biết lớp cụ thể của component.
     */
    public function exclusiveMethodOfConcreteComponentA(): string
    {
        return "A";
    }
}

class ConcreteComponentB implements Component
{
    /**
     * Tương tự: visitConcreteComponentB tương ứng với ConcreteComponentB.
     */
    public function accept(Visitor $visitor): void
    {
        $visitor->visitConcreteComponentB($this);
    }

    public function specialMethodOfConcreteComponentB(): string
    {
        return "B";
    }
}

/**
 * Interface Visitor khai báo các phương thức visit tương ứng với từng lớp component. Kiểu tham số của mỗi phương thức giúp Visitor xác định chính xác lớp component đang xử lý.
 */
interface Visitor
{
    public function visitConcreteComponentA(ConcreteComponentA $element): void;

    public function visitConcreteComponentB(ConcreteComponentB $element): void;
}

/**
 * Concrete Visitor triển khai nhiều phiên bản của cùng thuật toán, dùng được với mọi Concrete Component. Visitor hữu ích nhất với cấu trúc object phức tạp như cây Composite; thuật toán có thể lưu trạng thái trung gian khi xử lý các object.
 */
class ConcreteVisitor1 implements Visitor
{
    public function visitConcreteComponentA(ConcreteComponentA $element): void
    {
        echo $element->exclusiveMethodOfConcreteComponentA() . " + ConcreteVisitor1\n";
    }

    public function visitConcreteComponentB(ConcreteComponentB $element): void
    {
        echo $element->specialMethodOfConcreteComponentB() . " + ConcreteVisitor1\n";
    }
}

class ConcreteVisitor2 implements Visitor
{
    public function visitConcreteComponentA(ConcreteComponentA $element): void
    {
        echo $element->exclusiveMethodOfConcreteComponentA() . " + ConcreteVisitor2\n";
    }

    public function visitConcreteComponentB(ConcreteComponentB $element): void
    {
        echo $element->specialMethodOfConcreteComponentB() . " + ConcreteVisitor2\n";
    }
}

/**
 * Client code chạy thao tác Visitor trên tập phần tử bất kỳ mà không cần xác định lớp cụ thể. Phương thức accept chuyển lời gọi đến phương thức phù hợp trong Visitor.
 */
function clientCode(array $components, Visitor $visitor)
{
    // ...
    foreach ($components as $component) {
        $component->accept($visitor);
    }
    // ...
}

$components = [
    new ConcreteComponentA(),
    new ConcreteComponentB(),
];

echo "Client code làm việc với mọi Visitor qua interface Visitor cơ sở:\n";
$visitor1 = new ConcreteVisitor1();
clientCode($components, $visitor1);
echo "\n";

echo "Nhờ đó cùng client code có thể làm việc với nhiều loại Visitor:\n";
$visitor2 = new ConcreteVisitor2();
clientCode($components, $visitor2);
