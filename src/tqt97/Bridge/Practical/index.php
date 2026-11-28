<?php

namespace tqt97\Bridge\Practical;

/**
 * Design Pattern Bridge.
 * Mục đích: Tách phần trừu tượng khỏi phần triển khai để hai hệ phân cấp có thể phát triển độc lập.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Abstraction.
 */
abstract class Page
{
    /**
     * @var Renderer
     */
    protected $renderer;

    /**
     * Abstraction thường được khởi tạo cùng một đối tượng Implementation.
     */
    public function __construct(Renderer $renderer)
    {
        $this->renderer = $renderer;
    }

    /**
     * Bridge cho phép thay thế Implementation được liên kết trong lúc chương trình chạy.
     */
    public function changeRenderer(Renderer $renderer): void
    {
        $this->renderer = $renderer;
    }

    /**
     * Hành vi `view` vẫn ở dạng trừu tượng vì chỉ Concrete Abstraction mới cung cấp được hành vi này.
     */
    abstract public function view(): string;
}

/**
 * Concrete Abstraction này đại diện cho một trang đơn giản.
 */
class SimplePage extends Page
{
    protected $title;
    protected $content;

    public function __construct(Renderer $renderer, string $title, string $content)
    {
        parent::__construct($renderer);
        $this->title = $title;
        $this->content = $content;
    }

    public function view(): string
    {
        return $this->renderer->renderParts([
            $this->renderer->renderHeader(),
            $this->renderer->renderTitle($this->title),
            $this->renderer->renderTextBlock($this->content),
            $this->renderer->renderFooter()
        ]);
    }
}

/**
 * Concrete Abstraction này đại diện cho một trang phức tạp hơn.
 */
class ProductPage extends Page
{
    protected $product;

    public function __construct(Renderer $renderer, Product $product)
    {
        parent::__construct($renderer);
        $this->product = $product;
    }

    public function view(): string
    {
        return $this->renderer->renderParts([
            $this->renderer->renderHeader(),
            $this->renderer->renderTitle($this->product->getTitle()),
            $this->renderer->renderTextBlock($this->product->getDescription()),
            $this->renderer->renderImage($this->product->getImage()),
            $this->renderer->renderTextBlock('$' . number_format($this->product->getPrice(), 2)),
            $this->renderer->renderLink("/cart/add/" . $this->product->getId(), "Thêm vào giỏ hàng"),
            $this->renderer->renderFooter()
        ]);
    }
}

/**
 * Lớp hỗ trợ cho ProductPage.
 */
class Product
{
    private $id, $title, $description, $image, $price;

    public function __construct(
        string $id,
        string $title,
        string $description,
        string $image,
        float $price
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->image = $image;
        $this->price = $price;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getImage(): string
    {
        return $this->image;
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}


/**
 * Implementation khai báo các phương thức nền tảng thực hiện công việc thực tế. Ở ví dụ này, nó cung cấp các phương thức render để ghép thành trang web. Các Abstraction khác nhau có thể dùng những phương thức khác nhau.
 */
interface Renderer
{
    public function renderTitle(string $title): string;

    public function renderTextBlock(string $text): string;

    public function renderImage(string $url): string;

    public function renderLink(string $url, string $title): string;

    public function renderHeader(): string;

    public function renderFooter(): string;

    public function renderParts(array $parts): string;
}

/**
 * Concrete Implementation này render trang web thành HTML.
 */
class HTMLRenderer implements Renderer
{
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function escapeUrl(string $url): string
    {
        $scheme = parse_url($url, PHP_URL_SCHEME);
        if ($scheme === false ||
            ($scheme !== null && !in_array(strtolower($scheme), ['http', 'https'], true))) {
            throw new \InvalidArgumentException('Chỉ chấp nhận URL HTTP hoặc HTTPS.');
        }

        return $this->escape($url);
    }

    public function renderTitle(string $title): string
    {
        return "<h1>" . $this->escape($title) . "</h1>";
    }

    public function renderTextBlock(string $text): string
    {
        return "<div class='text'>" . $this->escape($text) . "</div>";
    }

    public function renderImage(string $url): string
    {
        return '<img src="' . $this->escapeUrl($url) . '">';
    }

    public function renderLink(string $url, string $title): string
    {
        return '<a href="' . $this->escapeUrl($url) . '">' .
            $this->escape($title) . '</a>';
    }

    public function renderHeader(): string
    {
        return "<html><body>";
    }

    public function renderFooter(): string
    {
        return "</body></html>";
    }

    public function renderParts(array $parts): string
    {
        return implode("\n", $parts);
    }
}

/**
 * Concrete Implementation này render trang web thành chuỗi JSON.
 */
class JsonRenderer implements Renderer
{
    private function encodeValue($value): string
    {
        return json_encode(
            $value,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    public function renderTitle(string $title): string
    {
        return '"title": ' . $this->encodeValue($title);
    }

    public function renderTextBlock(string $text): string
    {
        return '"text": ' . $this->encodeValue($text);
    }

    public function renderImage(string $url): string
    {
        return '"img": ' . $this->encodeValue($url);
    }

    public function renderLink(string $url, string $title): string
    {
        return '"link": ' . $this->encodeValue([
            'href' => $url,
            'title' => $title,
        ]);
    }

    public function renderHeader(): string
    {
        return '';
    }

    public function renderFooter(): string
    {
        return '';
    }

    public function renderParts(array $parts): string
    {
        return "{\n" . implode(",\n", array_filter($parts)) . "\n}";
    }
}

/**
 * Thông thường, client code chỉ làm việc với các đối tượng Abstraction.
 */
function clientCode(Page $page)
{
    // ...

    echo $page->view();

    // ...
}

/**
 * Có thể chạy client code với mọi tổ hợp Abstraction và Implementation đã cấu hình sẵn.
 */
$HTMLRenderer = new HTMLRenderer();
$JSONRenderer = new JsonRenderer();

$page = new SimplePage($HTMLRenderer, "Trang chủ", "Chào mừng bạn đến với website!");
echo "Bản HTML của trang nội dung đơn giản:\n";
clientCode($page);
echo "\n\n";

/**
 * Nếu cần, Abstraction có thể đổi Implementation được liên kết khi chương trình đang chạy.
 */
$page->changeRenderer($JSONRenderer);
echo "Bản JSON của trang nội dung đơn giản, được render bằng cùng client code:\n";
clientCode($page);
echo "\n\n";


$product = new Product(
    "123",
    "Star Wars, episode1",
    "Ngày xửa ngày xưa, ở một thiên hà xa xôi...",
    "/images/star-wars.jpeg",
    39.95
);

$page = new ProductPage($HTMLRenderer, $product);
echo "Bản HTML của trang sản phẩm, dùng cùng client code:\n";
clientCode($page);
echo "\n\n";

$page->changeRenderer($JSONRenderer);
echo "Bản JSON của trang nội dung đơn giản, dùng cùng client code:\n";
clientCode($page);
