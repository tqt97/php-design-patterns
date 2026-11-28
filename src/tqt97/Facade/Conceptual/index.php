<?php

namespace tqt97\Facade\Conceptual;

/**
 * Design Pattern Facade.
 * Mục đích: Cung cấp giao diện đơn giản cho một hệ thống con phức tạp.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Facade cung cấp interface đơn giản cho logic phức tạp của một hoặc nhiều subsystem. Nó chuyển yêu cầu client đến đối tượng phù hợp, quản lý vòng đời của chúng và che đi độ phức tạp không cần thiết.
 */
class Facade
{
    protected $subsystem1;

    protected $subsystem2;

    /**
     * Tùy nhu cầu ứng dụng, Facade có thể nhận subsystem object hiện có hoặc tự tạo chúng.
     */
    public function __construct(
        ?Subsystem1 $subsystem1 = null,
        ?Subsystem2 $subsystem2 = null
    ) {
        $this->subsystem1 = $subsystem1 ?: new Subsystem1();
        $this->subsystem2 = $subsystem2 ?: new Subsystem2();
    }

    /**
     * Phương thức Facade là lối tắt tiện lợi đến chức năng phức tạp của subsystem. Client chỉ truy cập được một phần chức năng của subsystem.
     */
    public function operation(): string
    {
        $result = "Facade khởi tạo các subsystem:\n";
        $result .= $this->subsystem1->operation1();
        $result .= $this->subsystem2->operation1();
        $result .= "Facade yêu cầu các subsystem thực hiện thao tác:\n";
        $result .= $this->subsystem1->operationN();
        $result .= $this->subsystem2->operationZ();

        return $result;
    }
}

/**
 * Subsystem có thể nhận yêu cầu từ Facade hoặc trực tiếp từ client. Dù theo cách nào, Facade vẫn chỉ là một client khác đối với Subsystem, không thuộc về nó.
 */
class Subsystem1
{
    public function operation1(): string
    {
        return "Subsystem1: Sẵn sàng!\n";
    }

    // ...

    public function operationN(): string
    {
        return "Subsystem1: Bắt đầu!\n";
    }
}

/**
 * Một số Facade có thể làm việc với nhiều subsystem cùng lúc.
 */
class Subsystem2
{
    public function operation1(): string
    {
        return "Subsystem2: Chuẩn bị!\n";
    }

    // ...

    public function operationZ(): string
    {
        return "Subsystem2: Khai hỏa!\n";
    }
}

/**
 * Client code truy cập subsystem phức tạp qua interface đơn giản của Facade. Nếu Facade quản lý vòng đời subsystem, client thậm chí không cần biết subsystem tồn tại. Cách này giúp kiểm soát độ phức tạp.
 */
function clientCode(Facade $facade)
{
    // ...

    echo $facade->operation();

    // ...
}

/**
 * Client có thể đã tạo sẵn một số subsystem object. Khi đó, khởi tạo Facade bằng các object này có thể hợp lý hơn để Facade tự tạo instance mới.
 */
$subsystem1 = new Subsystem1();
$subsystem2 = new Subsystem2();
$facade = new Facade($subsystem1, $subsystem2);
clientCode($facade);
