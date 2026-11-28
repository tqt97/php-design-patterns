<?php

namespace tqt97\Iterator\Practical;

/**
 * Design Pattern Iterator.
 * Mục đích: Duyệt tuần tự các phần tử trong một tập hợp mà không để lộ cách lưu trữ bên trong.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Iterator đọc tệp CSV.
 */
class CsvIterator implements \Iterator
{
    const ROW_SIZE = 4096;

    /**
     * Con trỏ đến tệp CSV.
     * @var resource
     */
    protected $filePointer = null;

    /**
     * Phần tử hiện tại, được trả về ở mỗi vòng lặp.
     * @var array|false|null
     */
    protected $currentElement = null;

    /**
     * Bộ đếm dòng.
     * @var int
     */
    protected $rowCounter = 0;

    /**
     * Ký tự phân cách trong tệp CSV.
     * @var string
     */
    protected $delimiter = null;

    /**
     * Constructor mở tệp CSV và ném exception nếu thất bại.
     * @param string $file Đường dẫn đến tệp CSV.
     * @param string $delimiter Ký tự phân cách.
     * @throws \RuntimeException
     */
    public function __construct(string $file, string $delimiter = ',')
    {
        $this->filePointer = @fopen($file, 'rb');
        if ($this->filePointer === false) {
            throw new \RuntimeException('Không thể mở tệp CSV: ' . $file);
        }

        $this->delimiter = $delimiter;
    }

    public function __destruct()
    {
        if (is_resource($this->filePointer)) {
            fclose($this->filePointer);
        }
    }

    /**
     * Đặt lại con trỏ tệp.
     */
    public function rewind(): void
    {
        $this->rowCounter = 0;
        rewind($this->filePointer);
        $this->readNextRow();
    }

    private function readNextRow(): void
    {
        $this->currentElement = fgetcsv(
            $this->filePointer,
            self::ROW_SIZE,
            $this->delimiter,
            '"',
            '\\'
        );
    }

    /**
     * Trả về các trường của dòng CSV hiện tại.
     * @return array|null Các trường của dòng hiện tại hoặc null khi hết tệp.
     */
    public function current(): ?array
    {
        return $this->currentElement === false ? null : $this->currentElement;
    }

    /**
     * Trả về số thứ tự của dòng hiện tại.
     * @return int Số thứ tự dòng.
     */
    public function key(): int
    {
        return $this->rowCounter;
    }

    /**
     * Chuyển sang dòng CSV tiếp theo.
     * @return bool Trả về true nếu đã đến EOF, ngược lại trả về false.
     */
    public function next(): void
    {
        $this->rowCounter++;
        $this->readNextRow();
    }

    /**
     * Kiểm tra dòng hiện tại có hợp lệ hay không.
     * @return bool Kết quả kiểm tra dòng kế tiếp.
     */
    public function valid(): bool
    {
        return $this->currentElement !== false;
    }
}

/**
 * Client code.
 */
$csv = new CsvIterator(__DIR__ . '/cats.csv');

foreach ($csv as $key => $row) {
    print_r($row);
}
