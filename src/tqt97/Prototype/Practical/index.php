<?php

namespace tqt97\Prototype\Practical;

/**
 * Design Pattern Prototype.
 * Mục đích: Tạo đối tượng mới bằng cách sao chép một đối tượng mẫu đã có.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Prototype.
 */
class Page
{
    private $title;

    private $body;

    /**
     * @var Author
     */
    private $author;

    private $comments = [];

    /**
     * @var \DateTime
     */
    private $date;

    // +100 trường private khác.

    public function __construct(string $title, string $body, Author $author)
    {
        $this->title = $title;
        $this->body = $body;
        $this->author = $author;
        $this->author->addToPage($this);
        $this->date = new \DateTime();
    }

    public function addComment(string $comment): void
    {
        $this->comments[] = $comment;
    }

    /**
     * Có thể chọn dữ liệu nào được sao chép sang object mới. Ví dụ, khi clone một trang: đặt tiêu đề mới theo dạng Bản sao của ...; giữ nguyên Author của trang và thêm trang đã clone vào danh sách trang của Author; không sao chép bình luận từ trang cũ; đồng thời gắn một object ngày giờ mới cho trang.
     */
    public function __clone()
    {
        $this->title = "Bản sao của " . $this->title;
        $this->author->addToPage($this);
        $this->comments = [];
        $this->date = new \DateTime();
    }
}

class Author
{
    private $name;

    /**
     * @var Page[]
     */
    private $pages = [];

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function addToPage(Page $page): void
    {
        $this->pages[] = $page;
    }
}

/**
 * Client code.
 */
function clientCode()
{
    $author = new Author("John Smith");
    $page = new Page("Mẹo trong ngày", "Bình tĩnh và tiếp tục tiến lên.", $author);

    // ...

    $page->addComment("Mẹo hay, cảm ơn!");

    // ...

    $draft = clone $page;
    echo "Thông tin bản clone. Lưu ý Author hiện tham chiếu đến hai object.\n\n";
    print_r($draft);
}

clientCode();
