<?php

namespace tqt97\FactoryMethod\Conceptual;

/**
 * Design Pattern Factory Method.
 * Mục đích: Định nghĩa phương thức tạo đối tượng để lớp con quyết định lớp cụ thể cần khởi tạo.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Creator khai báo Factory Method để trả về một đối tượng Product. Các lớp con của Creator thường cung cấp triển khai cho phương thức này.
 */
abstract class Creator
{
    /**
     * Creator cũng có thể cung cấp triển khai mặc định cho Factory Method.
     */
    abstract public function factoryMethod(): Product;

    /**
     * Dù tên là Creator, trách nhiệm chính thường không phải tạo product. Lớp thường chứa logic nghiệp vụ cốt lõi dựa trên Product do Factory Method trả về. Lớp con có thể gián tiếp thay đổi logic bằng cách ghi đè Factory Method để trả về loại product khác.
     */
    public function someOperation(): string
    {
        // Gọi Factory Method để tạo đối tượng Product.
        $product = $this->factoryMethod();
        // Sau đó sử dụng product.
        $result = "Creator: Code của cùng Creator vừa hoạt động với " .
            $product->operation();

        return $result;
    }
}

/**
 * Concrete Creator ghi đè Factory Method để đổi loại product được tạo.
 */
class ConcreteCreator1 extends Creator
{
    /**
     * Chữ ký phương thức vẫn dùng kiểu product trừu tượng dù kết quả thực tế là Concrete Product. Nhờ vậy Creator không phụ thuộc vào lớp product cụ thể.
     */
    public function factoryMethod(): Product
    {
        return new ConcreteProduct1();
    }
}

class ConcreteCreator2 extends Creator
{
    public function factoryMethod(): Product
    {
        return new ConcreteProduct2();
    }
}

/**
 * Interface Product khai báo các thao tác mà mọi Concrete Product phải triển khai.
 */
interface Product
{
    public function operation(): string;
}

/**
 * Concrete Product cung cấp các cách triển khai khác nhau cho interface Product.
 */
class ConcreteProduct1 implements Product
{
    public function operation(): string
    {
        return "{Kết quả của ConcreteProduct1}";
    }
}

class ConcreteProduct2 implements Product
{
    public function operation(): string
    {
        return "{Kết quả của ConcreteProduct2}";
    }
}

/**
 * Client code dùng instance của Concrete Creator qua interface cơ sở. Chừng nào client còn làm việc qua interface này, có thể truyền vào lớp con Creator bất kỳ.
 */
function clientCode(Creator $creator)
{
    // ...
    echo "Client: Tôi không biết lớp Creator cụ thể, nhưng code vẫn hoạt động.\n"
        . $creator->someOperation();
    // ...
}

/**
 * Application chọn loại Creator dựa trên cấu hình hoặc môi trường.
 */
echo "App: Khởi chạy với ConcreteCreator1.\n";
clientCode(new ConcreteCreator1());
echo "\n\n";

echo "App: Khởi chạy với ConcreteCreator2.\n";
clientCode(new ConcreteCreator2());
