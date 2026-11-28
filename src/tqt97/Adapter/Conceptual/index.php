<?php

namespace tqt97\Adapter\Conceptual;

/**
 * Design Pattern Adapter.
 * Mục đích: Cung cấp giao diện thống nhất để các đối tượng có giao diện không tương thích vẫn làm việc cùng nhau.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Target định nghĩa interface theo miền nghiệp vụ mà client code sử dụng.
 */
class Target
{
    public function request(): string
    {
        return "Target: Hành vi mặc định của Target.";
    }
}

/**
 * Adaptee có hành vi hữu ích nhưng interface không tương thích với client code hiện tại. Cần adapter hóa Adaptee trước khi client code sử dụng được.
 */
class Adaptee
{
    public function specificRequest(): string
    {
        return ".eetpadA eht fo roivaheb laicepS";
    }
}

/**
 * Adapter giúp interface của Adaptee tương thích với interface Target.
 */
class Adapter extends Target
{
    private $adaptee;

    public function __construct(Adaptee $adaptee)
    {
        $this->adaptee = $adaptee;
    }

    public function request(): string
    {
        return "Adapter: (ĐÃ DỊCH) " . strrev($this->adaptee->specificRequest());
    }
}

/**
 * Client code hỗ trợ mọi lớp triển khai interface Target.
 */
function clientCode(Target $target)
{
    echo $target->request();
}

echo "Client: Có thể làm việc bình thường với các đối tượng Target:\n";
$target = new Target();
clientCode($target);
echo "\n\n";

$adaptee = new Adaptee();
echo "Client: Interface của Adaptee khá khác lạ, tôi không hiểu cách dùng:\n";
echo "Adaptee: " . $adaptee->specificRequest();
echo "\n\n";

echo "Client: Nhưng tôi có thể dùng nó thông qua Adapter:\n";
$adapter = new Adapter($adaptee);
clientCode($adapter);
