<?php

namespace tqt97\State\Practical;

/**
 * Design Pattern State.
 * Ví dụ: Luồng xử lý đơn hàng thay đổi hành vi theo trạng thái.
 */
class Order
{
    private $state;

    public function __construct(OrderState $state)
    {
        $this->transitionTo($state);
    }

    public function transitionTo(OrderState $state): void
    {
        $this->state = $state;
        $this->state->setOrder($this);
        echo 'Đơn hàng chuyển sang trạng thái ' . get_class($state) . ".\n";
    }

    public function pay(): void
    {
        $this->state->pay();
    }

    public function ship(): void
    {
        $this->state->ship();
    }
}

abstract class OrderState
{
    protected $order;

    public function setOrder(Order $order): void
    {
        $this->order = $order;
    }

    abstract public function pay(): void;

    abstract public function ship(): void;
}

class PendingPaymentState extends OrderState
{
    public function pay(): void
    {
        echo "Thanh toán thành công.\n";
        $this->order->transitionTo(new PaidState());
    }

    public function ship(): void
    {
        echo "Chưa thể giao hàng: đơn hàng chưa được thanh toán.\n";
    }
}

class PaidState extends OrderState
{
    public function pay(): void
    {
        echo "Đơn hàng đã được thanh toán.\n";
    }

    public function ship(): void
    {
        echo "Đơn hàng đã được gửi đi.\n";
        $this->order->transitionTo(new ShippedState());
    }
}

class ShippedState extends OrderState
{
    public function pay(): void
    {
        echo "Không thể thanh toán lại: đơn hàng đã được gửi đi.\n";
    }

    public function ship(): void
    {
        echo "Đơn hàng đã được gửi đi trước đó.\n";
    }
}

// Client code yêu cầu Order xử lý thao tác; trạng thái hiện tại quyết định hành vi.
$order = new Order(new PendingPaymentState());
$order->ship();
$order->pay();
$order->ship();
