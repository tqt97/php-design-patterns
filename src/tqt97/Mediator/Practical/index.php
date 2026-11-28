<?php

namespace tqt97\Mediator\Practical;

/**
 * Design Pattern Mediator.
 * Mục đích: Tập trung giao tiếp giữa các đối tượng vào một trung gian để giảm phụ thuộc lẫn nhau.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Event Dispatcher đóng vai trò Mediator và chứa logic đăng ký cũng như thông báo event. Mediator cổ điển thường phụ thuộc vào lớp component cụ thể, còn ví dụ này chỉ phụ thuộc vào interface trừu tượng. Ta đạt được mức độ tách biệt này nhờ cách thiết lập kết nối: component tự đăng ký các event quan tâm qua interface subscription của Mediator. Không dùng trực tiếp Subject/Observer interface có sẵn của PHP vì như vậy sẽ kéo chúng quá xa khỏi mục đích thiết kế ban đầu.
 */
class EventDispatcher
{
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

    private function initEventGroup(string &$event = "*"): void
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

    public function attach(Observer $observer, string $event = "*"): void
    {
        $this->initEventGroup($event);

        $this->observers[$event][] = $observer;
    }

    public function detach(Observer $observer, string $event = "*"): void
    {
        $this->initEventGroup($event);

        foreach ($this->observers[$event] as $key => $registeredObserver) {
            if ($registeredObserver === $observer) {
                unset($this->observers[$event][$key]);
            }
        }
    }

    public function trigger(string $event, object $emitter, $data = null): void
    {
        echo "EventDispatcher: Đang phát '$event' event.\n";
        foreach ($this->getEventObservers($event) as $observer) {
            $observer->update($event, $emitter, $data);
        }
    }
}

/**
 * Helper function đơn giản để truy cập Event Dispatcher toàn cục.
 */
function events(): EventDispatcher
{
    static $eventDispatcher;
    if (!$eventDispatcher) {
        $eventDispatcher = new EventDispatcher();
    }

    return $eventDispatcher;
}

/**
 * Interface Observer định nghĩa cách component nhận thông báo event.
 */
interface Observer
{
    public function update(string $event, object $emitter, $data = null);
}

/**
 * Khác ví dụ Observer, ở đây UserRepository là component thông thường, không có phương thức riêng về event. Giống các component khác, lớp này dùng EventDispatcher để phát event và lắng nghe event khác.
 * @see \tqt97\Observer\Practical\UserRepository
 */
class UserRepository implements Observer
{
    /**
     * @var array Danh sách user của ứng dụng.
     */
    private $users = [];

    /**
     * Component có thể tự đăng ký event hoặc để client code đăng ký.
     */
    public function __construct()
    {
        events()->attach($this, "users:deleted");
    }

    /**
     * Component có thể quyết định xử lý event dựa trên tên event, emitter hoặc dữ liệu ngữ cảnh đi kèm.
     */
    public function update(string $event, object $emitter, $data = null): void
    {
        switch ($event) {
            case "users:deleted":
                if ($emitter === $this) {
                    return;
                }
                $this->deleteUser($data, true);
                break;
        }
    }

    // Các phương thức này đại diện cho logic nghiệp vụ của lớp.

    public function initialize(string $filename): void
    {
        echo "UserRepository: Đang tải dữ liệu user từ tệp.\n";
        // ...
        events()->trigger("users:init", $this, $filename);
    }

    public function createUser(array $data, bool $silent = false): User
    {
        echo "UserRepository: Đang tạo user.\n";

        $user = new User();
        $user->update($data);

        $id = bin2hex(random_bytes(16));
        $user->update(["id" => $id]);
        $this->users[$id] = $user;

        if (!$silent) {
            events()->trigger("users:created", $this, $user);
        }

        return $user;
    }

    public function updateUser(User $user, array $data, bool $silent = false): ?User
    {
        echo "UserRepository: Đang cập nhật user.\n";

        $id = $user->attributes["id"];
        if (!isset($this->users[$id])) {
            return null;
        }

        $user = $this->users[$id];
        $user->update($data);

        if (!$silent) {
            events()->trigger("users:updated", $this, $user);
        }

        return $user;
    }

    public function deleteUser(User $user, bool $silent = false): void
    {
        echo "UserRepository: Đang xóa user.\n";

        $id = $user->attributes["id"];
        if (!isset($this->users[$id])) {
            return;
        }

        unset($this->users[$id]);

        if (!$silent) {
            events()->trigger("users:deleted", $this, $user);
        }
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

    /**
     * Mọi object đều có thể phát event.
     */
    public function delete(): void
    {
        echo "User: Giờ tôi có thể tự xóa mà không cần lo về repository.\n";
        events()->trigger("users:deleted", $this, $this);
    }
}

/**
 * Concrete Component này ghi log mọi event mà nó đăng ký.
 */
class Logger implements Observer
{
    private $filename;

    public function __construct($filename)
    {
        $this->filename = $filename;
        if (file_exists($this->filename)) {
            unlink($this->filename);
        }
    }

    public function update(string $event, object $emitter, $data = null)
    {
        $entry = date("Y-m-d H:i:s") . ": '$event' với data '" . json_encode($data) . "'\n";
        file_put_contents($this->filename, $entry, FILE_APPEND);

        echo "Logger: Đã ghi '$event' vào log.\n";
    }
}

/**
 * Concrete Component này gửi hướng dẫn ban đầu cho user mới. Client chịu trách nhiệm gắn component này với event tạo user phù hợp.
 */
class OnboardingNotification implements Observer
{
    private $adminEmail;

    public function __construct(string $adminEmail)
    {
        $this->adminEmail = $adminEmail;
    }

    public function update(string $event, object $emitter, $data = null): void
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
events()->attach($repository, "facebook:update");

$logger = new Logger(__DIR__ . "/log.txt");
events()->attach($logger, "*");

$onboarding = new OnboardingNotification("1@example.com");
events()->attach($onboarding, "users:created");

// ...

$repository->initialize(__DIR__ . "/users.csv");

// ...

$user = $repository->createUser([
    "name" => "John Smith",
    "email" => "john99@example.com",
]);

// ...

$user->delete();
