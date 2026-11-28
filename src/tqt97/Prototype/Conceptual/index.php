<?php

namespace tqt97\Prototype\Conceptual;

/**
 * Design Pattern Prototype.
 * Mục đích: Tạo đối tượng mới bằng cách sao chép một đối tượng mẫu đã có.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Lớp ví dụ hỗ trợ clone. Ta sẽ xem các trường thuộc nhiều kiểu dữ liệu khác nhau được sao chép như thế nào.
 */
class Prototype
{
    public $primitive;
    public $component;
    public $circularReference;

    /**
     * PHP hỗ trợ clone sẵn. Có thể clone object mà không cần phương thức đặc biệt nếu các trường chỉ chứa kiểu nguyên thủy. Trường chứa object vẫn giữ tham chiếu trong bản clone, nên đôi khi cần clone cả object được tham chiếu bằng phương thức __clone().
     */
    public function __clone()
    {
        $this->component = clone $this->component;

        // Clone object có object lồng bên trong và tham chiếu ngược cần xử lý đặc biệt.
        // Sau khi clone xong,
        // object lồng bên trong cần trỏ về object đã clone,
        // thay vì object ban đầu.
        $this->circularReference = clone $this->circularReference;
        $this->circularReference->prototype = $this;
    }
}

class ComponentWithBackReference
{
    public $prototype;

    /**
     * Constructor không được gọi trong quá trình clone. Nếu constructor có logic phức tạp, có thể cần thực thi lại logic đó trong __clone().
     */
    public function __construct(Prototype $prototype)
    {
        $this->prototype = $prototype;
    }
}

/**
 * Client code.
 */
function clientCode()
{
    $p1 = new Prototype();
    $p1->primitive = 245;
    $p1->component = new \DateTime();
    $p1->circularReference = new ComponentWithBackReference($p1);

    $p2 = clone $p1;
    if ($p1->primitive === $p2->primitive) {
        echo "Các giá trị trường nguyên thủy đã được sao chép sang bản clone. Thành công!\n";
    } else {
        echo "Các giá trị trường nguyên thủy chưa được sao chép. Thất bại!\n";
    }
    if ($p1->component === $p2->component) {
        echo "Component đơn giản chưa được clone. Thất bại!\n";
    } else {
        echo "Component đơn giản đã được clone. Thành công!\n";
    }

    if ($p1->circularReference === $p2->circularReference) {
        echo "Component có tham chiếu ngược chưa được clone. Thất bại!\n";
    } else {
        echo "Component có tham chiếu ngược đã được clone. Thành công!\n";
    }

    if ($p1->circularReference->prototype === $p2->circularReference->prototype) {
        echo "Component có tham chiếu ngược vẫn liên kết với object gốc. Thất bại!\n";
    } else {
        echo "Component có tham chiếu ngược đã liên kết với bản clone. Thành công!\n";
    }
}

clientCode();
