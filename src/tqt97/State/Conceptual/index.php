<?php

namespace tqt97\State\Conceptual;

/**
 * Design Pattern State.
 * Mục đích: Thay đổi hành vi của đối tượng theo trạng thái nội bộ hiện tại.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Context định nghĩa interface mà client sử dụng và giữ tham chiếu đến State subclass đại diện cho trạng thái hiện tại.
 */
class Context
{
    /**
     * @var State Tham chiếu đến trạng thái hiện tại của Context.
     */
    private $state;

    public function __construct(State $state)
    {
        $this->transitionTo($state);
    }

    /**
     * Context cho phép thay đổi State object khi chương trình đang chạy.
     */
    public function transitionTo(State $state): void
    {
        echo "Context: Chuyển sang " . get_class($state) . ".\n";
        $this->state = $state;
        $this->state->setContext($this);
    }

    /**
     * Context ủy quyền một phần hành vi cho State object hiện tại.
     */
    public function request1(): void
    {
        $this->state->handle1();
    }

    public function request2(): void
    {
        $this->state->handle2();
    }
}

/**
 * State cơ sở khai báo các phương thức mà mọi Concrete State phải triển khai và giữ tham chiếu ngược đến Context liên kết. State có thể dùng tham chiếu này để chuyển Context sang State khác.
 */
abstract class State
{
    /**
     * @var Context
     */
    protected $context;

    public function setContext(Context $context)
    {
        $this->context = $context;
    }

    abstract public function handle1(): void;

    abstract public function handle2(): void;
}

/**
 * Concrete State triển khai các hành vi ứng với từng trạng thái của Context.
 */
class ConcreteStateA extends State
{
    public function handle1(): void
    {
        echo "ConcreteStateA xử lý request1.\n";
        echo "ConcreteStateA muốn thay đổi state của Context.\n";
        $this->context->transitionTo(new ConcreteStateB());
    }

    public function handle2(): void
    {
        echo "ConcreteStateA xử lý request2.\n";
    }
}

class ConcreteStateB extends State
{
    public function handle1(): void
    {
        echo "ConcreteStateB xử lý request1.\n";
    }

    public function handle2(): void
    {
        echo "ConcreteStateB xử lý request2.\n";
        echo "ConcreteStateB muốn thay đổi state của Context.\n";
        $this->context->transitionTo(new ConcreteStateA());
    }
}

/**
 * Client code.
 */
$context = new Context(new ConcreteStateA());
$context->request1();
$context->request2();
