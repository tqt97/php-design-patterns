<?php

namespace tqt97\Singleton\Conceptual;

/**
 * Design Pattern Singleton.
 * Mục đích: Đảm bảo một lớp chỉ có một thể hiện và cung cấp điểm truy cập dùng chung.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Lớp Singleton định nghĩa phương thức GetInstance thay cho constructor, giúp client luôn truy cập cùng một instance.
 */
class Singleton
{
    /**
     * Instance Singleton được lưu trong static field dạng array để hỗ trợ lớp con. Mỗi phần tử là instance của một lớp con Singleton cụ thể.
     */
    private static $instances = [];

    /**
     * Constructor Singleton nên là private để ngăn gọi trực tiếp bằng toán tử new.
     */
    protected function __construct()
    {
    }

    /**
     * Không nên cho phép clone Singleton.
     */
    protected function __clone()
    {
    }

    /**
     * Không nên khôi phục Singleton từ chuỗi.
     */
    public function __wakeup()
    {
        throw new \Exception("Không thể unserialize Singleton.");
    }

    /**
     * Đây là static method kiểm soát quyền truy cập instance. Lần gọi đầu tiên tạo object Singleton và lưu vào static field; các lần sau trả về object đã lưu. Cách triển khai này cho phép kế thừa Singleton mà vẫn giữ một instance cho mỗi lớp con.
     */
    public static function getInstance(): Singleton
    {
        $cls = static::class;
        if (!isset(self::$instances[$cls])) {
            self::$instances[$cls] = new static();
        }

        return self::$instances[$cls];
    }

    /**
     * Singleton cũng nên định nghĩa logic nghiệp vụ để thực thi trên instance.
     */
    public function someBusinessLogic()
    {
        // ...
    }
}

/**
 * Client code.
 */
function clientCode()
{
    $s1 = Singleton::getInstance();
    $s2 = Singleton::getInstance();
    if ($s1 === $s2) {
        echo "Singleton hoạt động: cả hai biến cùng chứa một instance.";
    } else {
        echo "Singleton không hoạt động: hai biến chứa instance khác nhau.";
    }
}

clientCode();
