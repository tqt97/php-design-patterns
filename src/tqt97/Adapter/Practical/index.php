<?php

namespace tqt97\Adapter\Practical;

/**
 * Design Pattern Adapter.
 * Mục đích: Cung cấp giao diện thống nhất để các đối tượng có giao diện không tương thích vẫn làm việc cùng nhau.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Interface Target đại diện cho interface mà các lớp trong ứng dụng đang tuân theo.
 */
interface Notification
{
    public function send(string $title, string $message);
}

/**
 * Đây là lớp hiện có triển khai interface Target. Nhiều ứng dụng có thể chưa định nghĩa interface rõ ràng. Khi đó, có thể mở rộng Adapter từ lớp sẵn có. Nếu cách đó không phù hợp, chẳng hạn SlackNotification không nên là lớp con của EmailNotification, hãy tách một interface riêng.
 */
class EmailNotification implements Notification
{
    private $adminEmail;

    public function __construct(string $adminEmail)
    {
        $this->adminEmail = $adminEmail;
    }

    public function send(string $title, string $message): void
    {
        echo "[Mô phỏng] Email có tiêu đề '$title' sẽ được gửi đến '{$this->adminEmail}' " .
            "với nội dung '$message'.\n";
    }
}

/**
 * Adaptee là lớp hữu ích nhưng không tương thích với interface Target. Không thể tùy ý sửa lớp này vì mã nguồn có thể thuộc thư viện bên thứ ba.
 */
class SlackApi
{
    private $login;
    private $apiKey;

    public function __construct(string $login, string $apiKey)
    {
        $this->login = $login;
        $this->apiKey = $apiKey;
    }

    public function logIn(): void
    {
        // Gửi yêu cầu xác thực đến dịch vụ Slack.
        echo "Đã đăng nhập tài khoản Slack '{$this->login}'.\n";
    }

    public function sendMessage(string $chatId, string $message): void
    {
        // Gửi yêu cầu đăng thông điệp đến dịch vụ Slack.
        echo "Đã đăng thông điệp sau vào cuộc trò chuyện '$chatId': '$message'.\n";
    }
}

/**
 * Adapter liên kết interface Target với lớp Adaptee. Ví dụ này dùng nó để gửi thông báo qua Slack API.
 */
class SlackNotification implements Notification
{
    private $slack;
    private $chatId;

    public function __construct(SlackApi $slack, string $chatId)
    {
        $this->slack = $slack;
        $this->chatId = $chatId;
    }

    /**
     * Adapter không chỉ chuyển đổi interface mà còn có thể đổi dữ liệu đầu vào sang định dạng mà Adaptee yêu cầu.
     */
    public function send(string $title, string $message): void
    {
        $slackMessage = "#" . $title . "# " . strip_tags($message);
        $this->slack->logIn();
        $this->slack->sendMessage($this->chatId, $slackMessage);
    }
}

/**
 * Client code có thể làm việc với mọi lớp triển khai interface Target.
 */
function clientCode(Notification $notification)
{
    // ...

    $notification->send(
        "Website đang gặp sự cố!",
        "<strong style='color:red;font-size: 50px;'>Cảnh báo!</strong> " .
        "Website không phản hồi. Hãy gọi quản trị viên để khôi phục!"
    );

    // ...
}

echo "Client code được thiết kế đúng và hoạt động với thông báo email:\n";
$notification = new EmailNotification("developers@example.com");
clientCode($notification);
echo "\n\n";


echo "Cùng client code có thể làm việc với lớp khác thông qua Adapter:\n";
$slackApi = new SlackApi("example.com", "XXXXXXXX");
$notification = new SlackNotification($slackApi, "Example.com Developers");
clientCode($notification);
