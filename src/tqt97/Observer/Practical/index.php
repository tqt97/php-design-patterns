<?php

namespace tqt97\Observer\Practical;

/**
 * Design Pattern Observer.
 * Mục đích: Thông báo cho các đối tượng đăng ký khi trạng thái của đối tượng được theo dõi thay đổi.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * UserRepository đóng vai trò Subject. Nhiều object theo dõi trạng thái nội bộ của nó, chẳng hạn khi thêm hoặc xóa user.
 */
class UserRepository implements \SplSubject
{
    /**
     * @var array Danh sách user.
     */
    private $users = [];

    // Phần hạ tầng quản lý Observer nằm ở đây.
    // Đây không phải toàn bộ trách nhiệm của lớp.
    // Logic nghiệp vụ chính được liệt kê bên dưới các phương thức này.

    /**
     * @var array
     */
    private $observers = [];

    public function __construct()
    {
        // Nhóm event đặc biệt dành cho observer muốn lắng nghe mọi event.
        // events.
        $this->observers["*"] = [];
    }

    private function initEventGroup(string $event = "*"): void
    {
        if (!isset($this->observers[$event])) {
            $this->observers[$event] = [];
        }
    }

    private function getEventObservers(string $event = "*"): array
    {
        $this->initEventGroup($event);
        $group = $this->observers[$event];
        $all = $this->observers["*"];

        return array_merge($group, $all);
    }

    public function attach(\SplObserver $observer, string $event = "*"): void
    {
        $this->initEventGroup($event);

        $this->observers[$event][] = $observer;
    }

    public function detach(\SplObserver $observer, string $event = "*"): void
    {
        $this->initEventGroup($event);

        foreach ($this->observers[$event] as $key => $registeredObserver) {
            if ($registeredObserver === $observer) {
                unset($this->observers[$event][$key]);
            }
        }
    }

    public function notify(string $event = "*", $data = null): void
    {
        echo "UserRepository: Đang phát '$event' event.\n";
        foreach ($this->getEventObservers($event) as $observer) {
            $observer->update($this, $event, $data);
        }
    }

    // Các phương thức bên dưới thể hiện logic nghiệp vụ của lớp.

    public function initialize($filename): void
    {
        echo "UserRepository: Đang tải dữ liệu user từ tệp.\n";
        // ...
        $this->notify("users:init", $filename);
    }

    public function createUser(array $data): User
    {
        echo "UserRepository: Đang tạo user.\n";

        $user = new User();
        $user->update($data);

        $id = bin2hex(random_bytes(16));
        $user->update(["id" => $id]);
        $this->users[$id] = $user;

        $this->notify("users:created", $user);

        return $user;
    }

    public function updateUser(User $user, array $data): ?User
    {
        echo "UserRepository: Đang cập nhật user.\n";

        $id = $user->attributes["id"];
        if (!isset($this->users[$id])) {
            return null;
        }

        $user = $this->users[$id];
        $user->update($data);

        $this->notify("users:updated", $user);

        return $user;
    }

    public function deleteUser(User $user): void
    {
        echo "UserRepository: Đang xóa user.\n";

        $id = $user->attributes["id"];
        if (!isset($this->users[$id])) {
            return;
        }

        unset($this->users[$id]);

        $this->notify("users:deleted", $user);
    }
}

/**
 * Giữ lớp User đơn giản vì nó không phải trọng tâm của ví dụ.
 */
class User
{
    public $attributes = [];

    public function update($data): void
    {
        $this->attributes = array_merge($this->attributes, $data);
    }
}

/**
 * Concrete Component này ghi log mọi event mà nó đăng ký.
 */
class Logger implements \SplObserver
{
    private $filename;

    public function __construct($filename)
    {
        $this->filename = $filename;
        if (file_exists($this->filename)) {
            unlink($this->filename);
        }
    }

    public function update(\SplSubject $repository, ?string $event = null, $data = null): void
    {
        $entry = date("Y-m-d H:i:s") . ": '$event' với data '" . json_encode($data) . "'\n";
        file_put_contents($this->filename, $entry, FILE_APPEND);

        echo "Logger: Đã ghi '$event' vào log.\n";
    }
}

/**
 * Concrete Component này gửi hướng dẫn ban đầu cho user mới. Client chịu trách nhiệm gắn component này với event tạo user phù hợp.
 */
class OnboardingNotification implements \SplObserver
{
    private $adminEmail;

    public function __construct($adminEmail)
    {
        $this->adminEmail = $adminEmail;
    }

    public function update(\SplSubject $repository, ?string $event = null, $data = null): void
    {
        // mail($this->adminEmail,
//     "Cần hướng dẫn hội nhập",
//     "Có người dùng mới. Thông tin của họ: " .json_encode($data));

        echo "OnboardingNotification: Đã gửi thông báo qua email!\n";
    }
}

/**
 * Client code.
 */

$repository = new UserRepository();
$repository->attach(new Logger(__DIR__ . "/log.txt"), "*");
$repository->attach(new OnboardingNotification("1@example.com"), "users:created");

$repository->initialize(__DIR__ . "/users.csv");

// ...

$user = $repository->createUser([
    "name" => "John Smith",
    "email" => "john99@example.com",
]);

// ...

$repository->deleteUser($user);
