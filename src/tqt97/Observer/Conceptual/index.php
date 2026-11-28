<?php

namespace tqt97\Observer\Conceptual;

/**
 * Design Pattern Observer.
 * Mục đích: Thông báo cho các đối tượng đăng ký khi trạng thái của đối tượng được theo dõi thay đổi.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * PHP có sẵn các interface hỗ trợ Observer Pattern. Interface SplSubject
 * quản lý observer và gửi thông báo:
 *
 * @link http://php.net/manual/en/class.splsubject.php
 *
 *     interface SplSubject
 *     {
 *         // Gắn observer vào subject.
 *         public function attach(SplObserver $observer);
 *
 *         // Gỡ observer khỏi subject.
 *         public function detach(SplObserver $observer);
 *
 *         // Thông báo cho mọi observer về một event.
 *         public function notify();
 *     }
 *
 * Interface SplObserver nhận thông báo từ subject:
 *
 * @link http://php.net/manual/en/class.splobserver.php
 *
 *     interface SplObserver
 *     {
 *         public function update(SplSubject $subject);
 *     }
 * @link http://php.net/manual/en/class.splsubject.php
 * @link http://php.net/manual/en/class.splobserver.php
 */

/**
 * Subject sở hữu trạng thái quan trọng và thông báo cho observer khi trạng thái thay đổi.
 */
class Subject implements \SplSubject
{
    /**
     * @var int Để đơn giản, trạng thái của Subject mà các subscriber cùng quan tâm được lưu trong biến này.
     */
    public $state;

    /**
     * @var \SplObjectStorage Danh sách subscriber. Trong ứng dụng thực tế, có thể lưu danh sách này chi tiết hơn, chẳng hạn phân loại theo event.
     */
    private $observers;

    public function __construct()
    {
        $this->observers = new \SplObjectStorage();
    }

    /**
     * Các phương thức quản lý đăng ký.
     */
    public function attach(\SplObserver $observer): void
    {
        echo "Subject: Đã gắn Observer.\n";
        $this->observers->attach($observer);
    }

    public function detach(\SplObserver $observer): void
    {
        $this->observers->detach($observer);
        echo "Subject: Đã gỡ Observer.\n";
    }

    /**
     * Kích hoạt cập nhật ở từng subscriber.
     */
    public function notify(): void
    {
        echo "Subject: Đang thông báo cho các Observer...\n";
        foreach ($this->observers as $observer) {
            $observer->update($this);
        }
    }

    /**
     * Logic đăng ký thường chỉ là một phần nhỏ trong chức năng của Subject. Subject thường chứa logic nghiệp vụ và gọi phương thức thông báo trước hoặc sau khi có sự kiện quan trọng.
     */
    public function someBusinessLogic(): void
    {
        echo "\nSubject: Tôi đang thực hiện một việc quan trọng.\n";
        $this->state = rand(0, 10);

        echo "Subject: Trạng thái vừa đổi thành: {$this->state}\n";
        $this->notify();
    }
}

/**
 * Concrete Observer phản hồi các cập nhật từ Subject mà nó đã đăng ký.
 */
class ConcreteObserverA implements \SplObserver
{
    public function update(\SplSubject $subject): void
    {
        if ($subject->state < 3) {
            echo "ConcreteObserverA: Đã phản hồi event.\n";
        }
    }
}

class ConcreteObserverB implements \SplObserver
{
    public function update(\SplSubject $subject): void
    {
        if ($subject->state == 0 || $subject->state >= 2) {
            echo "ConcreteObserverB: Đã phản hồi event.\n";
        }
    }
}

/**
 * Client code.
 */

$subject = new Subject();

$o1 = new ConcreteObserverA();
$subject->attach($o1);

$o2 = new ConcreteObserverB();
$subject->attach($o2);

$subject->someBusinessLogic();
$subject->someBusinessLogic();

$subject->detach($o2);

$subject->someBusinessLogic();
