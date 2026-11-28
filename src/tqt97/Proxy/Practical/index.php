<?php

namespace tqt97\Proxy\Practical;

/**
 * Design Pattern Proxy.
 * Mục đích: Đại diện cho đối tượng khác để kiểm soát quyền truy cập hoặc bổ sung hành vi.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Interface Subject mô tả interface của đối tượng thực. Nhiều ứng dụng không định nghĩa interface này rõ ràng; khi đó có thể mở rộng Proxy từ lớp ứng dụng hiện có. Nếu cách đó không phù hợp, hãy tách một interface riêng.
 */
interface Downloader
{
    public function download(string $url): string;
}

/**
 * Real Subject thực hiện công việc thật nhưng chưa tối ưu. Khi client tải cùng một tệp lần nữa, downloader vẫn tải lại thay vì lấy kết quả từ cache.
 */
class SimpleDownloader implements Downloader
{
    public function download(string $url): string
    {
        echo "Đang tải tệp từ Internet.\n";
        $result = @file_get_contents($url);
        if ($result === false) {
            throw new \RuntimeException('Không thể tải dữ liệu từ ' . $url);
        }

        echo "Đã tải bytes: " . strlen($result) . "\n";

        return $result;
    }
}

/**
 * Proxy này giúp quá trình tải hiệu quả hơn. Nó bọc downloader thật và ủy quyền lần tải đầu tiên, sau đó lưu kết quả vào cache để những lần gọi sau dùng lại tệp hiện có. Proxy phải triển khai cùng interface với Real Subject.
 */
class CachingDownloader implements Downloader
{
    /**
     * @var SimpleDownloader
     */
    private $downloader;

    /**
     * @var string[]
     */
    private $cache = [];

    public function __construct(SimpleDownloader $downloader)
    {
        $this->downloader = $downloader;
    }

    public function download(string $url): string
    {
        if (!isset($this->cache[$url])) {
            echo "CacheProxy MISS. ";
            $result = $this->downloader->download($url);
            $this->cache[$url] = $result;
        } else {
            echo "CacheProxy HIT. Đang lấy kết quả từ cache.\n";
        }
        return $this->cache[$url];
    }
}

/**
 * Client code có thể gửi nhiều yêu cầu tải giống nhau. Caching Proxy tiết kiệm thời gian và băng thông bằng cách trả kết quả từ cache. Client không biết mình đang làm việc với Proxy vì nó gọi downloader qua interface trừu tượng.
 */
function clientCode(Downloader $subject)
{
    // ...

    $result = $subject->download("http://example.com/");

    // Có thể cache các yêu cầu tải trùng lặp để tăng tốc.

    $result = $subject->download("http://example.com/");

    // ...
}

echo "Chạy client code với RealSubject:\n";
$realSubject = new SimpleDownloader();
clientCode($realSubject);

echo "\n";

echo "Chạy cùng client code với Proxy:\n";
$proxy = new CachingDownloader($realSubject);
clientCode($proxy);
