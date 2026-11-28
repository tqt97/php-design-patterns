<?php

namespace tqt97\Mediator\Conceptual;

/**
 * Design Pattern Mediator.
 * Mục đích: Tập trung giao tiếp giữa các đối tượng vào một trung gian để giảm phụ thuộc lẫn nhau.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Interface Mediator khai báo phương thức để component báo cho mediator về các event. Mediator có thể phản hồi event và chuyển việc thực thi sang component khác.
 */
interface Mediator
{
    public function notify(object $sender, string $event): void;
}

/**
 * Concrete Mediator phối hợp nhiều component để triển khai hành vi cộng tác.
 */
class ConcreteMediator implements Mediator
{
    private $component1;

    private $component2;

    public function __construct(Component1 $c1, Component2 $c2)
    {
        $this->component1 = $c1;
        $this->component1->setMediator($this);
        $this->component2 = $c2;
        $this->component2->setMediator($this);
    }

    public function notify(object $sender, string $event): void
    {
        if ($event == "A") {
            echo "Mediator phản hồi thao tác A và kích hoạt các thao tác sau:\n";
            $this->component2->doC();
        }

        if ($event == "D") {
            echo "Mediator phản hồi thao tác D và kích hoạt các thao tác sau:\n";
            $this->component1->doB();
            $this->component2->doC();
        }
    }
}

/**
 * Base Component cung cấp chức năng cơ bản để lưu instance mediator bên trong component.
 */
class BaseComponent
{
    protected $mediator;

    public function __construct(?Mediator $mediator = null)
    {
        $this->mediator = $mediator;
    }

    public function setMediator(Mediator $mediator): void
    {
        $this->mediator = $mediator;
    }
}

/**
 * Concrete Component triển khai các chức năng riêng, không phụ thuộc vào component khác hay lớp mediator cụ thể.
 */
class Component1 extends BaseComponent
{
    public function doA(): void
    {
        echo "Component 1 thực hiện A.\n";
        $this->mediator->notify($this, "A");
    }

    public function doB(): void
    {
        echo "Component 1 thực hiện B.\n";
        $this->mediator->notify($this, "B");
    }
}

class Component2 extends BaseComponent
{
    public function doC(): void
    {
        echo "Component 2 thực hiện C.\n";
        $this->mediator->notify($this, "C");
    }

    public function doD(): void
    {
        echo "Component 2 thực hiện D.\n";
        $this->mediator->notify($this, "D");
    }
}

/**
 * Client code.
 */
$c1 = new Component1();
$c2 = new Component2();
$mediator = new ConcreteMediator($c1, $c2);

echo "Client kích hoạt thao tác A.\n";
$c1->doA();

echo "\n";
echo "Client kích hoạt thao tác D.\n";
$c2->doD();
