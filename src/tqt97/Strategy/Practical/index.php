<?php

namespace tqt97\Strategy\Practical;

/**
 * Design Pattern Strategy.
 * Mục đích: Đóng gói các thuật toán thành những lớp riêng để có thể thay thế lẫn nhau.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Đây là router và controller của ứng dụng. Khi nhận request, lớp quyết định hành vi cần chạy. Với yêu cầu thanh toán, OrderController còn chọn payment method để xử lý. Vì vậy, lớp này đồng thời đóng vai trò Context và Client.
 */
class OrderController
{
    /**
     * Xử lý POST request.
     * @param $url
     * @param $data
     * @throws \Exception
     */
    public function post(string $url, array $data)
    {
        echo "Controller: POST request đến $url với " . json_encode($data) . "\n";

        $path = parse_url($url, PHP_URL_PATH);

        if (preg_match('#^/orders?$#', $path, $matches)) {
            $this->postNewOrder($data);
        } else {
            echo "Controller: trang 404\n";
        }
    }

    /**
     * Xử lý GET request.
     * @param $url
     * @throws \Exception
     */
    public function get(string $url): void
    {
        echo "Controller: GET request đến $url\n";

        $path = parse_url($url, PHP_URL_PATH);
        $query = parse_url($url, PHP_URL_QUERY);
        parse_str($query, $data);

        if (preg_match('#^/orders?$#', $path, $matches)) {
            $this->getAllOrders();
        } elseif (preg_match('#^/order/([0-9]+?)/payment/([a-z]+?)(/return)?$#', $path, $matches)) {
            $order = Order::get($matches[1]);

            // Payment method (Strategy) được chọn dựa trên giá trị
            // được gửi kèm request.
            $paymentMethod = PaymentFactory::getPaymentMethod($matches[2]);

            if (!isset($matches[3])) {
                $this->getPayment($paymentMethod, $order, $data);
            } else {
                $this->getPaymentReturn($paymentMethod, $order, $data);
            }
        } else {
            echo "Controller: trang 404\n";
        }
    }

    /**
     * POST /order {data}
     */
    public function postNewOrder(array $data): void
    {
        $order = new Order($data);
        echo "Controller: Đã tạo order #{$order->id}.\n";
    }

    /**
     * GET /orders
     */
    public function getAllOrders(): void
    {
        echo "Controller: Danh sách order:\n";
        foreach (Order::get() as $order) {
            echo json_encode($order, JSON_PRETTY_PRINT) . "\n";
        }
    }

    /**
     * GET /order/123/payment/XX
     */
    public function getPayment(PaymentMethod $method, Order $order, array $data): void
    {
        // Công việc thực tế được ủy quyền cho payment method object.
        $form = $method->getPaymentForm($order);
        echo "Controller: đây là form thanh toán:\n";
        echo $form . "\n";
    }

    /**
     * GET /order/123/payment/XXX/return?key=AJHKSJHJ3423&success=true
     */
    public function getPaymentReturn(PaymentMethod $method, Order $order, array $data): void
    {
        try {
            // Một loại công việc khác được ủy quyền cho payment method.
            if ($method->validateReturn($order, $data)) {
                echo "Controller: Cảm ơn bạn đã đặt hàng!\n";
                $order->complete();
            }
        } catch (\Exception $e) {
            echo "Controller: gặp exception (" . $e->getMessage() . ")\n";
        }
    }
}

/**
 * Biểu diễn rút gọn của lớp Order.
 */
class Order
{
    public $id;

    public $status;

    public $email;

    public $product;

    public $total;

    /**
     * Để đơn giản, các order đã tạo được lưu tại đây...
     * @var array
     */
    private static $orders = [];

    /**
     * ...và được truy cập từ đây.
     * @param int $orderId
     * @return mixed
     */
    public static function get(?int $orderId = null)
    {
        if ($orderId === null) {
            return static::$orders;
        } else {
            return static::$orders[$orderId];
        }
    }

    /**
     * Constructor Order gán giá trị cho các trường. Để đơn giản, ví dụ không thực hiện validation.
     * @param array $attributes
     */
    public function __construct(array $attributes)
    {
        $this->id = count(static::$orders);
        $this->status = "new";
        foreach (['email', 'product', 'total'] as $key) {
            if (array_key_exists($key, $attributes)) {
                $this->{$key} = $attributes[$key];
            }
        }
        static::$orders[$this->id] = $this;
    }

    /**
     * Phương thức được gọi khi order đã thanh toán.
     */
    public function complete(): void
    {
        $this->status = "completed";
        echo "Order: #{$this->id} đã chuyển sang trạng thái {$this->status}.";
    }
}

/**
 * Lớp này tạo Strategy phù hợp để xử lý thanh toán.
 */
class PaymentFactory
{
    /**
     * Lấy payment method theo ID.
     * @param $id
     * @return PaymentMethod
     * @throws \Exception
     */
    public static function getPaymentMethod(string $id): PaymentMethod
    {
        switch ($id) {
            case "cc":
                return new CreditCardPayment();
            case "paypal":
                return new PayPalPayment();
            default:
                throw new \Exception("Payment Method không xác định");
        }
    }
}

/**
 * Interface Strategy mô tả cách client sử dụng các Concrete Strategy. Strategy thực tế có thể mạnh mẽ hơn ví dụ thường gặp trên web, chẳng hạn có nhiều phương thức thay vì chỉ một thao tác nhỏ.
 */
interface PaymentMethod
{
    public function getPaymentForm(Order $order): string;

    public function validateReturn(Order $order, array $data): bool;
}

/**
 * Concrete Strategy này cung cấp form thanh toán và xác thực dữ liệu trả về cho thanh toán bằng thẻ tín dụng.
 */
/**
 * Strategy giả lập cục bộ; không xác thực callback của cổng thanh toán.
 */
class CreditCardPayment implements PaymentMethod
{
    public function getPaymentForm(Order $order): string
    {
        $returnURL = "https://our-website.com/" .
            "order/{$order->id}/payment/cc/return";
        $email = htmlspecialchars((string) $order->email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $total = htmlspecialchars((string) $order->total, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return <<<FORM
<form action="https://my-credit-card-processor.com/charge" method="POST">
    <input type="hidden" name="email" value="$email">
    <input type="hidden" name="total" value="$total">
    <input type="hidden" id="returnURL" value="$returnURL">
    <input type="text" id="cardholder-name">
    <input type="text" id="credit-card">
    <input type="text" id="expiration-date">
    <input type="text" id="ccv-number">
    <input type="submit" value="Pay">
</form>
FORM;
    }

    public function validateReturn(Order $order, array $data): bool
    {
        // Đây chỉ là luồng giả lập. Ứng dụng thật phải xác minh callback bằng SDK/API của nhà cung cấp.
        echo "CreditCardPayment: ...đang xác thực... ";

        if (($data['success'] ?? null) !== 'true') {
            throw new \Exception("Callback thanh toán không hợp lệ trong ví dụ mô phỏng.");
        }

        if (!isset($data['total']) || !is_numeric($data['total']) ||
            (int) round((float) $data['total'] * 100) !== (int) round((float) $order->total * 100)) {
            throw new \Exception("Số tiền thanh toán không đúng.");
        }

        echo "Hoàn tất!\n";

        return true;
    }
}

/**
 * Concrete Strategy này cung cấp form thanh toán và xác thực dữ liệu trả về cho PayPal.
 */
class PayPalPayment implements PaymentMethod
{
    public function getPaymentForm(Order $order): string
    {
        $returnURL = "https://our-website.com/" .
            "order/{$order->id}/payment/paypal/return";
        $email = htmlspecialchars((string) $order->email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $total = htmlspecialchars((string) $order->total, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return <<<FORM
<form action="https://paypal.com/payment" method="POST">
    <input type="hidden" name="email" value="$email">
    <input type="hidden" name="total" value="$total">
    <input type="hidden" id="returnURL" value="$returnURL">
    <input type="submit" value="Thanh toán qua PayPal">
</form>
FORM;
    }

    public function validateReturn(Order $order, array $data): bool
    {
        // DEMO ONLY: callback fields are client-controlled; this is not PayPal verification.
        if (($data['success'] ?? null) !== 'true' || !isset($data['total']) ||
            !is_numeric($data['total']) ||
            (int) round((float) $data['total'] * 100) !== (int) round((float) $order->total * 100)) {
            throw new \Exception("Callback thanh toán không hợp lệ trong ví dụ mô phỏng.");
        }

        echo "PayPalPayment: callback khớp dữ liệu mô phỏng (chưa xác minh với PayPal).\n";

        return true;
    }
}

/**
 * Client code.
 */

$controller = new OrderController();

echo "Client: Hãy tạo một số order\n";

$controller->post("/orders", [
    "email" => "me@example.com",
    "product" => "ABC Thức ăn cho mèo (XL)",
    "total" => 9.95,
]);

$controller->post("/orders", [
    "email" => "me@example.com",
    "product" => "XYZ Cát vệ sinh cho mèo (XXL)",
    "total" => 19.95,
]);

echo "\nClient: Liệt kê order của tôi\n";

$controller->get("/orders");

echo "\nClient: Tôi muốn thanh toán order thứ hai, hãy hiển thị form thanh toán\n";

$controller->get("/order/1/payment/paypal");

echo "\nClient: ...nhấn nút Thanh toán...\n";
echo "\nClient: Tôi được chuyển đến PayPal.\n";
echo "\nClient: ...thanh toán trên PayPal...\n";
echo "\nClient: Được rồi, tôi đã quay lại website.\n";

$controller->get("/order/1/payment/paypal/return" .
    "?key=c55a3964833a4b0fa4469ea94a057152&success=true&total=19.95");
