<?php

namespace tqt97\Proxy\Conceptual;

/**
 * Design Pattern Proxy.
 * Mục đích: Đại diện cho đối tượng khác để kiểm soát quyền truy cập hoặc bổ sung hành vi.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Interface Subject khai báo thao tác chung cho RealSubject và Proxy. Khi client làm việc với RealSubject qua interface này, có thể truyền Proxy thay cho đối tượng thật.
 */
interface Subject
{
    public function request(): void;
}

/**
 * RealSubject chứa logic nghiệp vụ cốt lõi. Nó thường thực hiện công việc hữu ích nhưng chậm hoặc nhạy cảm, chẳng hạn hiệu chỉnh dữ liệu đầu vào. Proxy có thể xử lý các vấn đề này mà không sửa mã RealSubject.
 */
class RealSubject implements Subject
{
    public function request(): void
    {
        echo "RealSubject: Đang xử lý yêu cầu.\n";
    }
}

/**
 * Proxy có interface giống hệt RealSubject.
 */
class Proxy implements Subject
{
    /**
     * @var RealSubject
     */
    private $realSubject;

    /**
     * Proxy giữ tham chiếu đến RealSubject. Đối tượng này có thể được lazy load hoặc được client truyền vào Proxy.
     */
    public function __construct(RealSubject $realSubject)
    {
        $this->realSubject = $realSubject;
    }

    /**
     * Các ứng dụng phổ biến của Proxy gồm lazy loading, caching, kiểm soát truy cập và logging. Proxy thực hiện một trong các việc này rồi, tùy kết quả, chuyển lời gọi đến phương thức tương ứng của RealSubject được liên kết.
     */
    public function request(): void
    {
        if ($this->checkAccess()) {
            $this->realSubject->request();
            $this->logAccess();
        }
    }

    private function checkAccess(): bool
    {
        // Đặt các bước kiểm tra thực tế tại đây.
        echo "Proxy: Đang kiểm tra quyền trước khi gửi yêu cầu thật.\n";

        return true;
    }

    private function logAccess(): void
    {
        echo "Proxy: Đang ghi log thời điểm yêu cầu.\n";
    }
}

/**
 * Client code nên làm việc với cả Subject và Proxy qua interface Subject để hỗ trợ cả hai. Trong thực tế, client thường làm việc trực tiếp với RealSubject; để triển khai pattern đơn giản hơn, có thể cho Proxy kế thừa lớp RealSubject.
 */
function clientCode(Subject $subject)
{
    // ...

    $subject->request();

    // ...
}

echo "Client: Chạy client code với RealSubject:\n";
$realSubject = new RealSubject();
clientCode($realSubject);

echo "\n";

echo "Client: Chạy cùng client code với Proxy:\n";
$proxy = new Proxy($realSubject);
clientCode($proxy);
