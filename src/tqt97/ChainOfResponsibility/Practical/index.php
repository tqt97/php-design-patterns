<?php

namespace tqt97\ChainOfResponsibility\Practical;

/**
 * Design Pattern Chain of Responsibility.
 * Mục đích: Chuyển yêu cầu qua chuỗi bộ xử lý; mỗi bộ xử lý có thể xử lý hoặc chuyển tiếp yêu cầu.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Chain of Responsibility cổ điển dùng một vai trò Handler cho các đối tượng trong chuỗi. Ví dụ này phân biệt middleware với handler cuối của ứng dụng, được gọi khi yêu cầu đi qua toàn bộ middleware. Lớp Middleware cơ sở định nghĩa interface để nối middleware thành chuỗi.
 */
abstract class Middleware
{
    /**
     * @var Middleware
     */
    private $next;

    /**
     * Có thể dùng phương thức này để tạo chuỗi middleware.
     */
    public function linkWith(Middleware $next): Middleware
    {
        $this->next = $next;

        return $next;
    }

    /**
     * Lớp con phải ghi đè phương thức này để thực hiện kiểm tra riêng. Nếu không xử lý được yêu cầu, lớp con có thể gọi lại cách triển khai của lớp cha.
     */
    public function check(string $email, string $password): bool
    {
        if (!$this->next) {
            return true;
        }

        return $this->next->check($email, $password);
    }
}

/**
 * Concrete Middleware này kiểm tra tài khoản người dùng có tồn tại với thông tin xác thực đã cho hay không.
 */
class UserExistsMiddleware extends Middleware
{
    private $server;

    public function __construct(Server $server)
    {
        $this->server = $server;
    }

    public function check(string $email, string $password): bool
    {
        if (!$this->server->hasEmail($email)) {
            echo "UserExistsMiddleware: Email này chưa được đăng ký!\n";

            return false;
        }

        if (!$this->server->isValidPassword($email, $password)) {
            echo "UserExistsMiddleware: Mật khẩu không đúng!\n";

            return false;
        }

        return parent::check($email, $password);
    }
}

/**
 * Concrete Middleware này kiểm tra người dùng gắn với yêu cầu có đủ quyền hay không.
 */
class RoleCheckMiddleware extends Middleware
{
    public function check(string $email, string $password): bool
    {
        if ($email === "admin@example.com") {
            echo "RoleCheckMiddleware: Xin chào, quản trị viên!\n";

            return true;
        }
        echo "RoleCheckMiddleware: Xin chào, người dùng!\n";

        return parent::check($email, $password);
    }
}

/**
 * Concrete Middleware này kiểm tra số lần đăng nhập thất bại có vượt giới hạn hay không.
 */
class ThrottlingMiddleware extends Middleware
{
    private $requestPerMinute;

    private $request;

    private $currentTime;

    public function __construct(int $requestPerMinute)
    {
        $this->requestPerMinute = $requestPerMinute;
        $this->currentTime = time();
    }

    /**
     * Có thể gọi `parent::check` ở đầu hoặc cuối phương thức. Cách này linh hoạt hơn vòng lặp đơn giản qua middleware: một middleware có thể đổi thứ tự kiểm tra bằng cách chạy bước kiểm tra sau các middleware khác.
     */
    public function check(string $email, string $password): bool
    {
        if (time() > $this->currentTime + 60) {
            $this->request = 0;
            $this->currentTime = time();
        }

        $this->request++;

        if ($this->request > $this->requestPerMinute) {
            echo "ThrottlingMiddleware: Đã vượt quá giới hạn yêu cầu!\n";
            return false;
        }

        return parent::check($email, $password);
    }
}

/**
 * Lớp Server đóng vai trò handler thực tế của ứng dụng. Nó dùng Chain of Responsibility để chạy các middleware xác thực trước khi thực hiện nghiệp vụ gắn với yêu cầu.
 */
class Server
{
    private $users = [];

    /**
     * @var Middleware
     */
    private $middleware;

    /**
     * Client có thể cấu hình server bằng một chuỗi middleware.
     */
    public function setMiddleware(Middleware $middleware): void
    {
        $this->middleware = $middleware;
    }

    /**
     * Server nhận email và mật khẩu từ client rồi gửi yêu cầu xác thực qua middleware.
     */
    public function logIn(string $email, string $password): bool
    {
        if ($this->middleware->check($email, $password)) {
            echo "Server: Xác thực thành công!\n";

            // Thực hiện nghiệp vụ dành cho người dùng đã được xác thực.

            return true;
        }

        return false;
    }

    public function register(string $email, string $password): void
    {
        $this->users[$email] = password_hash($password, PASSWORD_DEFAULT);
    }

    public function hasEmail(string $email): bool
    {
        return isset($this->users[$email]);
    }

    public function isValidPassword(string $email, string $password): bool
    {
        return isset($this->users[$email]) &&
            password_verify($password, $this->users[$email]);
    }
}

/**
 * Client code.
 */
$server = new Server();
$server->register("admin@example.com", "admin_pass");
$server->register("user@example.com", "user_pass");

// Các middleware được nối thành chuỗi. Client có thể tạo cấu hình chuỗi khác nhau tùy nhu cầu.
// Server nhận chuỗi middleware từ client code.
$middleware = new ThrottlingMiddleware(2);
$middleware
    ->linkWith(new UserExistsMiddleware($server))
    ->linkWith(new RoleCheckMiddleware());

// Server nhận chuỗi middleware từ client code.
$server->setMiddleware($middleware);

// ...

do {
    echo "\nNhập email:\n";
    $email = readline();
    // Chỉ nhập mật khẩu demo; readline hiển thị ký tự khi gõ.
    echo "Nhập mật khẩu demo (ký tự sẽ hiển thị):\n";
    $password = readline();
    $success = $server->logIn($email, $password);
} while (!$success);
