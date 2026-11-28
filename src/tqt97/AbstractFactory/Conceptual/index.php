<?php

namespace tqt97\AbstractFactory\Conceptual;

/**
 * Design Pattern Abstract Factory.
 * Mục đích: Tạo các họ đối tượng liên quan mà không phụ thuộc vào lớp cụ thể của chúng.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Interface Abstract Factory khai báo các phương thức trả về những Abstract Product khác nhau. Các product này tạo thành một họ và thường có thể phối hợp với nhau. Các biến thể khác nhau trong cùng họ không tương thích.
 */
interface AbstractFactory
{
    public function createProductA(): AbstractProductA;

    public function createProductB(): AbstractProductB;
}

/**
 * Concrete Factory tạo một họ product thuộc cùng biến thể và đảm bảo chúng tương thích. Phương thức khai báo kiểu trả về trừu tượng nhưng khởi tạo product cụ thể bên trong.
 */
class ConcreteFactory1 implements AbstractFactory
{
    public function createProductA(): AbstractProductA
    {
        return new ConcreteProductA1();
    }

    public function createProductB(): AbstractProductB
    {
        return new ConcreteProductB1();
    }
}

/**
 * Mỗi Concrete Factory tương ứng với một biến thể product.
 */
class ConcreteFactory2 implements AbstractFactory
{
    public function createProductA(): AbstractProductA
    {
        return new ConcreteProductA2();
    }

    public function createProductB(): AbstractProductB
    {
        return new ConcreteProductB2();
    }
}

/**
 * Mỗi loại product trong một họ nên có interface riêng. Tất cả biến thể của loại đó phải triển khai interface này.
 */
interface AbstractProductA
{
    public function usefulFunctionA(): string;
}

/**
 * Concrete Product được tạo bởi Concrete Factory tương ứng.
 */
class ConcreteProductA1 implements AbstractProductA
{
    public function usefulFunctionA(): string
    {
        return "Kết quả của Product A1.";
    }
}

class ConcreteProductA2 implements AbstractProductA
{
    public function usefulFunctionA(): string
    {
        return "Kết quả của Product A2.";
    }
}

/**
 * Đây là interface cơ sở của một loại product khác. Các product có thể tương tác, nhưng chỉ những product cùng biến thể cụ thể mới phối hợp đúng cách.
 */
interface AbstractProductB
{
    /**
     * Product B có thể thực hiện chức năng riêng.
     */
    public function usefulFunctionB(): string;

    /**
     * Product B cũng có thể phối hợp với Product A. Abstract Factory đảm bảo mọi product do nó tạo ra cùng biến thể và tương thích với nhau.
     */
    public function anotherUsefulFunctionB(AbstractProductA $collaborator): string;
}

/**
 * Concrete Product được tạo bởi Concrete Factory tương ứng.
 */
class ConcreteProductB1 implements AbstractProductB
{
    public function usefulFunctionB(): string
    {
        return "Kết quả của Product B1.";
    }

    /**
     * Product B1 chỉ hoạt động đúng với Product A1. Dù vậy, nó vẫn nhận mọi đối tượng triển khai AbstractProductA làm đối số.
     */
    public function anotherUsefulFunctionB(AbstractProductA $collaborator): string
    {
        $result = $collaborator->usefulFunctionA();

        return "Kết quả Product B1 phối hợp với ({$result})";
    }
}

class ConcreteProductB2 implements AbstractProductB
{
    public function usefulFunctionB(): string
    {
        return "Kết quả của Product B2.";
    }

    /**
     * Product B2 chỉ hoạt động đúng với Product A2. Dù vậy, nó vẫn nhận mọi đối tượng triển khai AbstractProductA làm đối số.
     */
    public function anotherUsefulFunctionB(AbstractProductA $collaborator): string
    {
        $result = $collaborator->usefulFunctionA();

        return "Kết quả Product B2 phối hợp với ({$result})";
    }
}

/**
 * Client code chỉ làm việc với factory và product qua kiểu trừu tượng AbstractFactory và AbstractProduct. Nhờ vậy, có thể truyền lớp con bất kỳ mà không làm hỏng client code.
 */
function clientCode(AbstractFactory $factory)
{
    $productA = $factory->createProductA();
    $productB = $factory->createProductB();

    echo $productB->usefulFunctionB() . "\n";
    echo $productB->anotherUsefulFunctionB($productA) . "\n";
}

/**
 * Client code có thể làm việc với mọi Concrete Factory.
 */
echo "Client: Thử client code với loại factory thứ nhất:\n";
clientCode(new ConcreteFactory1());

echo "\n";

echo "Client: Thử cùng client code với loại factory thứ hai:\n";
clientCode(new ConcreteFactory2());
