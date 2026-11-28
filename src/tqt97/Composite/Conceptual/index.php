<?php

namespace tqt97\Composite\Conceptual;

/**
 * Design Pattern Composite.
 * Mục đích: Tổ chức đối tượng thành cấu trúc cây và xử lý đối tượng đơn lẻ như một nhóm.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Lớp Component cơ sở khai báo thao tác chung cho cả đối tượng đơn giản lẫn đối tượng phức hợp.
 */
abstract class Component
{
    /**
     * @var Component|null
     */
    protected $parent;

    /**
     * Component cơ sở có thể khai báo interface để thiết lập và truy cập parent trong cây, đồng thời cung cấp triển khai mặc định.
     */
    public function setParent(?Component $parent)
    {
        $this->parent = $parent;
    }

    public function getParent(): ?Component
    {
        return $this->parent;
    }

    /**
     * Có thể đặt thao tác quản lý child trong Component cơ sở để client code không cần biết Concrete Component khi lắp ráp cây. Đổi lại, các phương thức này sẽ rỗng ở component dạng leaf.
     */
    public function add(Component $component): void
    {
    }

    public function remove(Component $component): void
    {
    }

    /**
     * Có thể cung cấp phương thức để client code biết component có thể chứa child hay không.
     */
    public function isComposite(): bool
    {
        return false;
    }

    /**
     * Component cơ sở có thể triển khai hành vi mặc định hoặc để lớp cụ thể tự triển khai bằng cách khai báo phương thức là abstract.
     */
    abstract public function operation(): string;
}

/**
 * Leaf đại diện cho nút cuối trong cấu trúc và không thể chứa child. Thông thường Leaf làm công việc thực tế, còn Composite ủy quyền cho component con.
 */
class Leaf extends Component
{
    public function operation(): string
    {
        return "Leaf";
    }
}

/**
 * Composite đại diện cho component phức hợp có thể chứa child. Nó thường ủy quyền công việc cho component con rồi tổng hợp kết quả.
 */
class Composite extends Component
{
    /**
     * @var \SplObjectStorage
     */
    protected $children;

    public function __construct()
    {
        $this->children = new \SplObjectStorage();
    }

    /**
     * Composite có thể thêm hoặc xóa component đơn giản hay phức hợp khỏi danh sách child.
     */
    public function add(Component $component): void
    {
        $this->children->attach($component);
        $component->setParent($this);
    }

    public function remove(Component $component): void
    {
        $this->children->detach($component);
        $component->setParent(null);
    }

    public function isComposite(): bool
    {
        return true;
    }

    /**
     * Composite đệ quy qua các child, thu thập và tổng hợp kết quả. Vì mỗi child tiếp tục chuyển lời gọi xuống các child của nó, toàn bộ cây đối tượng sẽ được duyệt.
     */
    public function operation(): string
    {
        $results = [];
        foreach ($this->children as $child) {
            $results[] = $child->operation();
        }

        return "Branch(" . implode("+", $results) . ")";
    }
}

/**
 * Client code làm việc với mọi component thông qua interface cơ sở.
 */
function clientCode(Component $component)
{
    // ...

    echo "RESULT: " . $component->operation();

    // ...
}

/**
 * Nhờ vậy client code hỗ trợ các Leaf đơn giản...
 */
$simple = new Leaf();
echo "Client: Tôi có một component đơn giản:\n";
clientCode($simple);
echo "\n\n";

/**
 * ...cũng như các Composite phức hợp.
 */
$tree = new Composite();
$branch1 = new Composite();
$branch1->add(new Leaf());
$branch1->add(new Leaf());
$branch2 = new Composite();
$branch2->add(new Leaf());
$tree->add($branch1);
$tree->add($branch2);
echo "Client: Bây giờ tôi có cây Composite:\n";
clientCode($tree);
echo "\n\n";

/**
 * Vì thao tác quản lý child nằm trong Component cơ sở, client code có thể làm việc với component đơn giản hoặc phức hợp mà không phụ thuộc vào lớp cụ thể.
 */
function clientCode2(Component $component1, Component $component2)
{
    // ...

    if ($component1->isComposite()) {
        $component1->add($component2);
    }
    echo "RESULT: " . $component1->operation();

    // ...
}

echo "Client: Tôi không cần kiểm tra lớp component ngay cả khi quản lý cây:\n";
clientCode2($tree, $simple);
