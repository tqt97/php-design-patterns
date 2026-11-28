<?php

namespace tqt97\Iterator\Conceptual;

/**
 * Design Pattern Iterator.
 * Mục đích: Duyệt tuần tự các phần tử trong một tập hợp mà không để lộ cách lưu trữ bên trong.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

use Iterator;

/**
 * PHP có sẵn interface Iterator, tích hợp thuận tiện với vòng lặp foreach. Tài liệu chính thức mô tả các phương thức current, next, key, valid và rewind. PHP cũng có IteratorAggregate cho collection; interface này cung cấp getIterator để trả về một Traversable.
 */

/**
 * Concrete Iterator triển khai các thuật toán duyệt khác nhau và luôn lưu vị trí duyệt hiện tại.
 */
class AlphabeticalOrderIterator implements \Iterator
{
    /**
     * @var WordsCollection
     */
    private $collection;

    /**
     * @var int Vị trí hiện tại khi duyệt. Iterator có thể cần thêm nhiều trường để lưu trạng thái, nhất là khi phục vụ một loại collection cụ thể.
     */
    private $position = 0;

    /**
     * @var bool Biến này cho biết hướng duyệt.
     */
    private $reverse = false;

    public function __construct($collection, $reverse = false)
    {
        $this->collection = $collection;
        $this->reverse = $reverse;
    }

    public function rewind()
    {
        $this->position = $this->reverse ?
            count($this->collection->getItems()) - 1 : 0;
    }

    public function current()
    {
        return $this->collection->getItems()[$this->position];
    }

    public function key()
    {
        return $this->position;
    }

    public function next()
    {
        $this->position = $this->position + ($this->reverse ? -1 : 1);
    }

    public function valid()
    {
        return isset($this->collection->getItems()[$this->position]);
    }
}

/**
 * Concrete Collection cung cấp một hoặc nhiều phương thức tạo Iterator mới tương thích với collection đó.
 */
class WordsCollection implements \IteratorAggregate
{
    private $items = [];

    public function getItems()
    {
        return $this->items;
    }

    public function addItem($item)
    {
        $this->items[] = $item;
    }

    public function getIterator(): Iterator
    {
        return new AlphabeticalOrderIterator($this);
    }

    public function getReverseIterator(): Iterator
    {
        return new AlphabeticalOrderIterator($this, true);
    }
}

/**
 * Tùy mức độ ẩn chi tiết trong chương trình, client code có thể biết hoặc không biết các lớp Concrete Iterator và Collection.
 */
$collection = new WordsCollection();
$collection->addItem("Thứ nhất");
$collection->addItem("Thứ hai");
$collection->addItem("Thứ ba");

echo "Duyệt xuôi:\n";
foreach ($collection->getIterator() as $item) {
    echo $item . "\n";
}

echo "\n";
echo "Duyệt ngược:\n";
foreach ($collection->getReverseIterator() as $item) {
    echo $item . "\n";
}
