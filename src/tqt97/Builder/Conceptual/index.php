<?php

namespace tqt97\Builder\Conceptual;

/**
 * Design Pattern Builder.
 * Mục đích: Xây dựng đối tượng phức tạp từng bước và tạo nhiều cách biểu diễn từ cùng một quy trình.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Interface Builder khai báo các phương thức tạo từng phần của Product.
 */
interface Builder
{
    public function producePartA(): void;

    public function producePartB(): void;

    public function producePartC(): void;
}

/**
 * Concrete Builder triển khai interface Builder và cung cấp cách thực hiện riêng cho từng bước xây dựng. Chương trình có thể có nhiều biến thể Builder với cách triển khai khác nhau.
 */
class ConcreteBuilder1 implements Builder
{
    private $product;

    /**
     * Builder mới nên chứa một Product rỗng để dùng trong quá trình lắp ráp.
     */
    public function __construct()
    {
        $this->reset();
    }

    public function reset(): void
    {
        $this->product = new Product1();
    }

    /**
     * Mọi bước xây dựng đều thao tác trên cùng một Product.
     */
    public function producePartA(): void
    {
        $this->product->parts[] = "PartA1";
    }

    public function producePartB(): void
    {
        $this->product->parts[] = "PartB1";
    }

    public function producePartC(): void
    {
        $this->product->parts[] = "PartC1";
    }

    /**
     * Concrete Builder tự cung cấp phương thức lấy kết quả vì các Builder khác nhau có thể tạo ra Product hoàn toàn khác nhau, không cùng interface. Do đó, không thể khai báo phương thức này trong interface Builder cơ sở ở ngôn ngữ định kiểu tĩnh. PHP là ngôn ngữ định kiểu động nên vẫn có thể khai báo, nhưng ví dụ không làm vậy để dễ hiểu hơn. Thông thường, sau khi trả kết quả cho client, Builder được đặt lại để bắt đầu tạo Product mới. Có thể gọi reset ở cuối `getProduct`; đây là quy ước chứ không bắt buộc. Builder cũng có thể chờ client gọi reset tường minh trước khi bỏ kết quả cũ.
     */
    public function getProduct(): Product1
    {
        $result = $this->product;
        $this->reset();

        return $result;
    }
}

/**
 * Builder phù hợp khi Product phức tạp và cần nhiều cấu hình. Khác với các Creational Pattern khác, Concrete Builder có thể tạo những Product không liên quan và không cùng interface.
 */
class Product1
{
    public $parts = [];

    public function listParts(): void
    {
        echo "Các phần của Product: " . implode(', ', $this->parts) . "\n\n";
    }
}

/**
 * Director chỉ chịu trách nhiệm gọi các bước xây dựng theo thứ tự cụ thể. Nó hữu ích khi Product cần được tạo theo một trình tự hoặc cấu hình nhất định. Director không bắt buộc vì client có thể điều khiển Builder trực tiếp.
 */
class Director
{
    /**
     * @var Builder
     */
    private $builder;

    /**
     * Director làm việc với bất kỳ Builder nào client truyền vào. Nhờ vậy, client có thể thay đổi loại Product cuối cùng.
     */
    public function setBuilder(Builder $builder): void
    {
        $this->builder = $builder;
    }

    /**
     * Director có thể tạo nhiều biến thể Product bằng cùng các bước xây dựng.
     */
    public function buildMinimalViableProduct(): void
    {
        $this->builder->producePartA();
    }

    public function buildFullFeaturedProduct(): void
    {
        $this->builder->producePartA();
        $this->builder->producePartB();
        $this->builder->producePartC();
    }
}

/**
 * Client code tạo Builder, truyền nó cho Director rồi bắt đầu quá trình xây dựng. Sau đó, kết quả được lấy từ Builder.
 */
function clientCode(Director $director)
{
    $builder = new ConcreteBuilder1();
    $director->setBuilder($builder);

    echo "Product cơ bản tiêu chuẩn:\n";
    $director->buildMinimalViableProduct();
    $builder->getProduct()->listParts();

    echo "Product tiêu chuẩn đầy đủ tính năng:\n";
    $director->buildFullFeaturedProduct();
    $builder->getProduct()->listParts();

    // Có thể dùng Builder mà không cần lớp Director.
    echo "Product tùy chỉnh:\n";
    $builder->producePartA();
    $builder->producePartC();
    $builder->getProduct()->listParts();
}

$director = new Director();
clientCode($director);
