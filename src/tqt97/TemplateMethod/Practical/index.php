<?php

namespace tqt97\TemplateMethod\Practical;

/**
 * Design Pattern Template Method.
 * Mục đích: Định nghĩa khung thuật toán ở lớp cha và cho phép lớp con tùy chỉnh một số bước.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Abstract Class định nghĩa Template Method và khai báo các bước của nó.
 */
abstract class SocialNetwork
{
    protected $username;

    protected $password;

    public function __construct(string $username, string $password)
    {
        $this->username = $username;
        $this->password = $password;
    }

    /**
     * Template Method thực tế gọi các bước trừu tượng theo thứ tự cụ thể. Lớp con có thể triển khai toàn bộ bước để phương thức này đăng nội dung lên mạng xã hội.
     */
    public function post(string $message): bool
    {
        // Xác thực trước khi đăng. Mỗi mạng xã hội dùng
        // cách xác thực khác nhau.
        if ($this->logIn($this->username, $this->password)) {
            // Gửi dữ liệu bài đăng. Mỗi mạng xã hội có API riêng.
            $result = $this->sendData($message);
            // ...
            $this->logOut();

            return $result;
        }

        return false;
    }

    /**
     * Các bước được khai báo abstract để buộc lớp con triển khai đầy đủ.
     */
    abstract public function logIn(string $userName, string $password): bool;

    abstract public function sendData(string $message): bool;

    abstract public function logOut(): void;
}

/**
 * Concrete Class này triển khai Facebook API (thực ra chỉ mô phỏng).
 */
class Facebook extends SocialNetwork
{
    public function logIn(string $userName, string $password): bool
    {
        echo "\nĐang kiểm tra thông tin xác thực...\n";
        echo "Tên: " . $this->username . "\n";
        echo "Mật khẩu: " . str_repeat("*", strlen($this->password)) . "\n";

        simulateNetworkLatency();

        echo "\n\nFacebook: '" . $this->username . "' đã đăng nhập thành công.\n";

        return true;
    }

    public function sendData(string $message): bool
    {
        echo "Facebook: '" . $this->username . "' đã đăng '" . $message . "'.\n";

        return true;
    }

    public function logOut(): void
    {
        echo "Facebook: '" . $this->username . "' đã đăng xuất.\n";
    }
}

/**
 * Concrete Class này triển khai Twitter API.
 */
class Twitter extends SocialNetwork
{
    public function logIn(string $userName, string $password): bool
    {
        echo "\nĐang kiểm tra thông tin xác thực...\n";
        echo "Tên: " . $this->username . "\n";
        echo "Mật khẩu: " . str_repeat("*", strlen($this->password)) . "\n";

        simulateNetworkLatency();

        echo "\n\nTwitter: '" . $this->username . "' đã đăng nhập thành công.\n";

        return true;
    }

    public function sendData(string $message): bool
    {
        echo "Twitter: '" . $this->username . "' đã đăng '" . $message . "'.\n";

        return true;
    }

    public function logOut(): void
    {
        echo "Twitter: '" . $this->username . "' đã đăng xuất.\n";
    }
}

/**
 * Helper function nhỏ giúp thời gian chờ trông thực tế hơn.
 */
function simulateNetworkLatency()
{
    $i = 0;
    while ($i < 5) {
        echo ".";
        sleep(1);
        $i++;
    }
}

/**
 * Client code.
 */
echo "Tên người dùng: \n";
$username = readline();
echo "Mật khẩu: \n";
$password = readline();
echo "Thông điệp: \n";
$message = readline();

echo "\nChọn mạng xã hội để đăng thông điệp:\n" .
    "1 - Facebook\n" .
    "2 - Twitter\n";
$choice = readline();

// Giờ hãy tạo object mạng xã hội phù hợp rồi gửi thông điệp.
if ($choice == 1) {
    $network = new Facebook($username, $password);
} elseif ($choice == 2) {
    $network = new Twitter($username, $password);
} else {
    die("Xin lỗi, tôi chưa hiểu ý bạn.\n");
}
$network->post($message);
