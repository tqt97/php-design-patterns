<?php

namespace tqt97\Singleton\Practical;

/**
 * Design Pattern Singleton.
 * Mục đích: Đảm bảo một lớp chỉ có một thể hiện và cung cấp điểm truy cập dùng chung.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Nếu ứng dụng cần nhiều loại Singleton, có thể đặt các tính năng cơ bản trong lớp cha và chuyển logic nghiệp vụ thực tế, chẳng hạn logging, sang lớp con.
 */
class Singleton
{
    /**
     * Instance Singleton thường nằm trong static field. Ở đây field là array để mỗi lớp con Singleton lưu instance riêng.
     */
    private static $instances = [];

    /**
     * Constructor Singleton không nên public. Tuy nhiên, nó cũng không thể private nếu cần hỗ trợ kế thừa.
     */
    protected function __construct()
    {
    }

    /**
     * Singleton không cho phép clone hoặc unserialize.
     */
    protected function __clone()
    {
    }

    public function __wakeup()
    {
        throw new \Exception("Không thể unserialize Singleton");
    }

    /**
     * Phương thức dùng để lấy instance Singleton.
     */
    public static function getInstance()
    {
        $subclass = static::class;
        if (!isset(self::$instances[$subclass])) {
            // Ở đây dùng từ khóa static thay cho tên lớp cụ thể.
            // Trong ngữ cảnh này, static có nghĩa là tên của lớp hiện tại.
            // Điều này quan trọng vì khi gọi phương thức trên lớp con,
            // ta muốn tạo instance của chính lớp con đó
            // tại đây.

            self::$instances[$subclass] = new static();
        }
        return self::$instances[$subclass];
    }
}

/**
 * Logging class là ứng dụng Singleton phổ biến. Thường cần một đối tượng duy nhất ghi vào một log file dùng chung và cần cách truy cập instance đó từ mọi nơi trong ứng dụng.
 */
class Logger extends Singleton
{
    /**
     * Resource trỏ đến log file.
     */
    private $fileHandle;

    /**
     * Vì constructor Singleton chỉ chạy một lần nên tại mỗi thời điểm chỉ mở một resource file. Để ví dụ đơn giản, ở đây dùng console stream thay cho file thật.
     */
    protected function __construct()
    {
        $this->fileHandle = fopen('php://stdout', 'w');
    }

    /**
     * Ghi một dòng log vào resource file đã mở.
     */
    public function writeLog(string $message): void
    {
        $date = date('Y-m-d');
        fwrite($this->fileHandle, "$date: $message\n");
    }

    /**
     * Ngắncut tiện lợi giúp client code cần ít mã hơn khi ghi log.
     */
    public static function log(string $message): void
    {
        $logger = static::getInstance();
        $logger->writeLog($message);
    }
}

/**
 * Dùng Singleton cho nơi lưu cấu hình cũng là cách làm phổ biến. Thường cần truy cập cấu hình ứng dụng từ nhiều nơi; Singleton cung cấp điểm truy cập tiện lợi.
 */
class Config extends Singleton
{
    private $hashmap = [];

    public function getValue(string $key): string
    {
        return $this->hashmap[$key];
    }

    public function setValue(string $key, string $value): void
    {
        $this->hashmap[$key] = $value;
    }
}

/**
 * Client code.
 */
Logger::log("Đã bắt đầu!");

// So sánh giá trị của Logger Singleton.
$l1 = Logger::getInstance();
$l2 = Logger::getInstance();
if ($l1 === $l2) {
    Logger::log("Logger chỉ có một instance.");
} else {
    Logger::log("Các Logger không giống nhau.");
}

// Kiểm tra cách Config Singleton lưu dữ liệu...
$config1 = Config::getInstance();
$login = "test_login";
$password = "test_password";
$config1->setValue("login", $login);
$config1->setValue("password", $password);
// ...và khôi phục dữ liệu.
$config2 = Config::getInstance();
if (
    $login == $config2->getValue("login") &&
    $password == $config2->getValue("password")
) {
    Logger::log("Config Singleton cũng hoạt động đúng.");
}

Logger::log("Đã kết thúc!");
