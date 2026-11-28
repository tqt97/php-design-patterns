<?php

namespace tqt97\Command\Practical;

/**
 * Design Pattern Command.
 * Mục đích: Đóng gói yêu cầu thành đối tượng để có thể truyền đi, xếp hàng hoặc hoàn tác.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Interface Command khai báo phương thức thực thi chính và các phương thức hỗ trợ lấy metadata của command.
 */
interface Command
{
    public function execute(): void;

    public function getId(): int;

    public function getStatus(): int;
}

/**
 * Web scraping Command cơ sở định nghĩa hạ tầng tải dữ liệu dùng chung cho các command scraping cụ thể.
 */
abstract class WebScrapingCommand implements Command
{
    public $id;

    public $status = 0;

    /**
     * @var string URL cần tải dữ liệu.
     */
    public $url;

    public function __construct(string $url)
    {
        $this->url = $url;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getURL(): string
    {
        return $this->url;
    }

    /**
     * Các phương thức thực thi của web scraping command khá giống nhau, nên lớp cơ sở cung cấp triển khai mặc định để lớp con ghi đè khi cần. Ở đây còn có một Behavioral Pattern khác.
     */
    public function execute(): void
    {
        $html = $this->download();
        $this->parse($html);
        $this->complete();
    }

    public function download(): string
    {
        $html = @file_get_contents($this->getURL());
        if ($html === false) {
            throw new \RuntimeException('Không tải được dữ liệu từ ' . $this->getURL());
        }
        echo "WebScrapingCommand: Đã tải {$this->url}\n";

        return $html;
    }

    abstract public function parse(string $html): void;

    public function complete(): void
    {
        $this->status = 1;
        Queue::get()->completeCommand($this);
    }
}

/**
 * Concrete Command dùng để lấy danh sách thể loại phim.
 */
class IMDBGenresScrapingCommand extends WebScrapingCommand
{
    public function __construct()
    {
        parent::__construct("https://www.imdb.com/feature/genre/");
    }

    /**
     * Trích xuất toàn bộ thể loại và URL tìm kiếm tương ứng từ trang này:
     */
    public function parse($html): void
    {
        preg_match_all("|href=\"(https://www.imdb.com/search/title\?genres=.*?)\"|", $html, $matches);
        echo "IMDBGenresScrapingCommand: Đã tìm thấy " . count($matches[1]) . " thể loại.\n";

        foreach ($matches[1] as $genre) {
            Queue::get()->add(new IMDBGenrePageScrapingCommand($genre));
        }
    }
}

/**
 * Concrete Command dùng để lấy danh sách phim thuộc một thể loại cụ thể.
 */
class IMDBGenrePageScrapingCommand extends WebScrapingCommand
{
    private $page;

    public function __construct(string $url, int $page = 1)
    {
        parent::__construct($url);
        $this->page = $page;
    }

    public function getURL(): string
    {
        return $this->url . '?page=' . $this->page;
    }

    /**
     * Trích xuất toàn bộ phim từ trang có dạng như sau:
     */
    public function parse(string $html): void
    {
        preg_match_all("|href=\"(/title/.*?/)\?ref_=adv_li_tt\"|", $html, $matches);
        echo "IMDBGenrePageScrapingCommand: Đã tìm thấy " . count($matches[1]) . " bộ phim.\n";

        foreach ($matches[1] as $moviePath) {
            $url = "https://www.imdb.com" . $moviePath;
            Queue::get()->add(new IMDBMovieScrapingCommand($url));
        }

        // Phân tích URL của trang tiếp theo.
        if (preg_match("|Next &#187;</a>|", $html)) {
            Queue::get()->add(new IMDBGenrePageScrapingCommand($this->url, $this->page + 1));
        }
    }
}

/**
 * Concrete Command dùng để lấy thông tin chi tiết phim.
 */
class IMDBMovieScrapingCommand extends WebScrapingCommand
{
    /**
     * Lấy thông tin phim từ trang có dạng như sau:
     */
    public function parse(string $html): void
    {
        if (!preg_match("|<h1 itemprop=\"name\" class=\"\">(.*?)</h1>|", $html, $matches)) {
            echo "IMDBMovieScrapingCommand: Không tìm thấy tiêu đề phim.\n";

            return;
        }

        $title = html_entity_decode(strip_tags($matches[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        echo "IMDBMovieScrapingCommand: Đã phân tích phim $title.\n";
    }
}

/**
 * Lớp Queue đóng vai trò Invoker. Nó xếp các command vào hàng đợi và thực thi lần lượt. Nếu script dừng đột ngột, có thể khôi phục queue cùng các command để không phải chạy lại những việc đã hoàn thành. Đây là queue rất đơn giản, lưu command trong SQLite cục bộ; ứng dụng thực tế có nhiều giải pháp queue ổn định hơn.
 */
class Queue
{
    private $db;

    public function __construct()
    {
        $this->db = new \SQLite3(
            __DIR__ . '/commands.sqlite',
            SQLITE3_OPEN_CREATE | SQLITE3_OPEN_READWRITE
        );

        $this->db->query('CREATE TABLE IF NOT EXISTS "commands" (
            "id" INTEGER PRIMARY KEY AUTOINCREMENT,
            "command" TEXT,
            "status" INTEGER
        )');
    }

    public function isEmpty(): bool
    {
        $query = 'SELECT COUNT("id") FROM "commands" WHERE status = 0';

        return $this->db->querySingle($query) === 0;
    }

    public function add(Command $command): void
    {
        $query = 'INSERT INTO commands (command, status) VALUES (:command, :status)';
        $statement = $this->db->prepare($query);
        $statement->bindValue(':command', base64_encode(serialize($command)));
        $statement->bindValue(':status', $command->getStatus());
        $statement->execute();
    }

    public function getCommand(): Command
    {
        $query = 'SELECT * FROM "commands" WHERE "status" = 0 LIMIT 1';
        $record = $this->db->querySingle($query, true);
        if (!is_array($record) || !isset($record['command'], $record['id'])) {
            throw new \RuntimeException('Không thể đọc command đang chờ trong queue.');
        }

        $serializedCommand = base64_decode($record['command'], true);
        if ($serializedCommand === false) {
            throw new \RuntimeException('Dữ liệu command trong queue không hợp lệ.');
        }

        $command = unserialize($serializedCommand, [
            'allowed_classes' => [
                IMDBGenresScrapingCommand::class,
                IMDBGenrePageScrapingCommand::class,
                IMDBMovieScrapingCommand::class,
            ],
        ]);
        if (!$command instanceof Command) {
            throw new \RuntimeException('Queue chứa object không phải Command hợp lệ.');
        }

        $command->id = $record['id'];

        return $command;
    }

    public function completeCommand(Command $command): void
    {
        $query = 'UPDATE commands SET status = :status WHERE id = :id';
        $statement = $this->db->prepare($query);
        $statement->bindValue(':status', $command->getStatus());
        $statement->bindValue(':id', $command->getId());
        $statement->execute();
    }

    public function work(): void
    {
        while (!$this->isEmpty()) {
            $command = $this->getCommand();
            $command->execute();
        }
    }

    /**
     * Để thuận tiện, đối tượng Queue dùng Singleton.
     */
    public static function get(): Queue
    {
        static $instance;
        if (!$instance) {
            $instance = new Queue();
        }

        return $instance;
    }
}

/**
 * Client code.
 */

$queue = Queue::get();

if ($queue->isEmpty()) {
    $queue->add(new IMDBGenresScrapingCommand());
}

$queue->work();
