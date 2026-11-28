<?php

namespace tqt97\FactoryMethod\Practical;

/**
 * Design Pattern Factory Method.
 * Mục đích: Định nghĩa phương thức tạo đối tượng để lớp con quyết định lớp cụ thể cần khởi tạo.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Creator khai báo Factory Method để thay cho việc gọi constructor trực tiếp. Nhờ vậy, lớp con của SocialNetworkPoster có thể đổi loại Product được tạo.
 */
abstract class SocialNetworkPoster
{
    /**
     * Đây là Factory Method thực tế. Phương thức trả về connector trừu tượng để lớp con có thể trả về Concrete Connector bất kỳ mà không phá vỡ hợp đồng của lớp cha.
     */
    abstract public function getSocialNetwork(): SocialNetworkConnector;

    /**
     * Khi Factory Method được dùng trong logic nghiệp vụ của Creator, lớp con có thể gián tiếp đổi logic bằng cách trả về connector thuộc loại khác.
     */
    public function post($content): void
    {
        // Gọi Factory Method để tạo Product...
        $network = $this->getSocialNetwork();
        // ...rồi sử dụng Product theo nhu cầu.
        $network->logIn();
        $network->createPost($content);
        $network->logout();
    }
}

/**
 * Concrete Creator này hỗ trợ Facebook và kế thừa phương thức post từ lớp cha. Client thực sự sử dụng các Concrete Creator.
 */
class FacebookPoster extends SocialNetworkPoster
{
    private $login, $password;

    public function __construct(string $login, string $password)
    {
        $this->login = $login;
        $this->password = $password;
    }

    public function getSocialNetwork(): SocialNetworkConnector
    {
        return new FacebookConnector($this->login, $this->password);
    }
}

/**
 * Concrete Creator này hỗ trợ LinkedIn.
 */
class LinkedInPoster extends SocialNetworkPoster
{
    private $email, $password;

    public function __construct(string $email, string $password)
    {
        $this->email = $email;
        $this->password = $password;
    }

    public function getSocialNetwork(): SocialNetworkConnector
    {
        return new LinkedInConnector($this->email, $this->password);
    }
}

/**
 * Interface Product khai báo hành vi của các loại product.
 */
interface SocialNetworkConnector
{
    public function logIn(): void;

    public function logOut(): void;

    public function createPost($content): void;
}

/**
 * Concrete Product này triển khai Facebook API.
 */
class FacebookConnector implements SocialNetworkConnector
{
    private $login, $password;

    public function __construct(string $login, string $password)
    {
        $this->login = $login;
        $this->password = $password;
    }

    public function logIn(): void
    {
        echo "Gửi HTTP API request để đăng nhập user $this->login (credential được ẩn)\n";
    }

    public function logOut(): void
    {
        echo "Gửi HTTP API request để đăng xuất user $this->login\n";
    }

    public function createPost($content): void
    {
        echo "Gửi HTTP API request để tạo bài đăng lên bảng tin Facebook.\n";
    }
}

/**
 * Concrete Product này triển khai LinkedIn API.
 */
class LinkedInConnector implements SocialNetworkConnector
{
    private $email, $password;

    public function __construct(string $email, string $password)
    {
        $this->email = $email;
        $this->password = $password;
    }

    public function logIn(): void
    {
        echo "Gửi HTTP API request để đăng nhập user $this->email (credential được ẩn)\n";
    }

    public function logOut(): void
    {
        echo "Gửi HTTP API request để đăng xuất user $this->email\n";
    }

    public function createPost($content): void
    {
        echo "Gửi HTTP API request để tạo bài đăng lên bảng tin LinkedIn.\n";
    }
}

/**
 * Client code có thể làm việc với lớp con SocialNetworkPoster bất kỳ vì không phụ thuộc vào lớp cụ thể.
 */
function clientCode(SocialNetworkPoster $creator)
{
    // ...
    $creator->post("Xin chào mọi người!");
    $creator->post("Sáng nay tôi đã ăn một chiếc hamburger lớn!");
    // ...
}

/**
 * Khi khởi tạo, ứng dụng có thể chọn mạng xã hội cần dùng, tạo instance của lớp con phù hợp rồi truyền nó cho client code.
 */
echo "Thử ConcreteCreator1:\n";
clientCode(new FacebookPoster("john_smith", "******"));
echo "\n\n";

echo "Thử ConcreteCreator2:\n";
clientCode(new LinkedInPoster("john_smith@example.com", "******"));
