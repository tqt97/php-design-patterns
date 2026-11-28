<?php

namespace tqt97\Composite\Practical;

/**
 * Design Pattern Composite.
 * Mục đích: Tổ chức đối tượng thành cấu trúc cây và xử lý đối tượng đơn lẻ như một nhóm.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Component cơ sở khai báo interface chung cho mọi component cụ thể. Ví dụ này tập trung vào hành vi render của các phần tử DOM.
 */
abstract class FormElement
{
    /**
     * Có thể dự đoán mọi phần tử DOM đều cần ba trường này.
     */
    protected $name;
    protected $title;
    protected $data = null;

    public function __construct(string $name, string $title)
    {
        $this->name = $name;
        $this->title = $title;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setData($data): void
    {
        $this->data = $data;
    }

    public function getData(): mixed
    {
        return $this->data;
    }

    /**
     * Mỗi phần tử DOM cụ thể phải tự triển khai render; ta có thể giả định tất cả đều trả về chuỗi.
     */
    abstract public function render(): string;
}

/**
 * Đây là component Leaf. Như mọi Leaf khác, nó không có child.
 */
class Input extends FormElement
{
    private $type;

    public function __construct(string $name, string $title, string $type)
    {
        parent::__construct($name, $title);
        $this->type = $type;
    }

    /**
     * Leaf không có child để chia sẻ công việc, nên thường chính Leaf thực hiện phần lớn xử lý trong Composite.
     */
    public function render(): string
    {
        $name = htmlspecialchars($this->name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $title = htmlspecialchars($this->title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $type = htmlspecialchars($this->type, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $value = htmlspecialchars((string) ($this->data ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return "<label for=\"{$name}\">{$title}</label>\n" .
            "<input name=\"{$name}\" type=\"{$type}\" value=\"{$value}\">\n";
    }
}

/**
 * Lớp Composite cơ sở triển khai hạ tầng quản lý child dùng chung cho các Concrete Composite.
 */
abstract class FieldComposite extends FormElement
{
    /**
     * @var FormElement[]
     */
    protected $fields = [];

    /**
     * Các phương thức thêm và xóa đối tượng con.
     */
    public function add(FormElement $field): void
    {
        $name = $field->getName();
        $this->fields[$name] = $field;
    }

    public function remove(FormElement $component): void
    {
        $this->fields = array_filter($this->fields, function ($child) use ($component) {
            return $child != $component;
        });
    }

    /**
     * Phương thức của Leaf chỉ cần thực hiện công việc của nó; phương thức Composite thường phải tính đến các đối tượng con. Ở đây Composite có thể nhận dữ liệu có cấu trúc.
     */
    public function setData($data): void
    {
        foreach ($this->fields as $name => $field) {
            if (isset($data[$name])) {
                $field->setData($data[$name]);
            }
        }
    }

    /**
     * Getter cũng áp dụng logic tương tự: trả về dữ liệu có cấu trúc của Composite (nếu có) cùng dữ liệu của tất cả child.
     */
    public function getData(): array
    {
        $data = [];

        foreach ($this->fields as $name => $field) {
            $data[$name] = $field->getData();
        }

        return $data;
    }

    /**
     * Triển khai render cơ sở của Composite ghép kết quả từ các child. Concrete Composite có thể tái sử dụng cách triển khai này.
     */
    public function render(): string
    {
        $output = "";

        foreach ($this->fields as $name => $field) {
            $output .= $field->render();
        }

        return $output;
    }
}

/**
 * Phần tử fieldset là một Concrete Composite.
 */
class Fieldset extends FieldComposite
{
    public function render(): string
    {
        // Kết quả render đã ghép của các child được đặt bên trong thẻ fieldset.
        // Đưa kết quả kết hợp từ child vào thẻ fieldset.
        $output = parent::render();
        $title = htmlspecialchars($this->title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return "<fieldset><legend>{$title}</legend>\n$output</fieldset>\n";
    }
}

/**
 * Phần tử form cũng là một Concrete Composite.
 */
class Form extends FieldComposite
{
    protected $url;

    public function __construct(string $name, string $title, string $url)
    {
        parent::__construct($name, $title);
        $this->url = $url;
    }

    public function render(): string
    {
        $output = parent::render();
        $url = htmlspecialchars($this->url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $title = htmlspecialchars($this->title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return "<form action=\"{$url}\">\n<h3>{$title}</h3>\n$output</form>\n";
    }
}

/**
 * Client code có interface thuận tiện để tạo cấu trúc cây phức hợp.
 */
function getProductForm(): FormElement
{
    $form = new Form('product', "Thêm sản phẩm", "/product/add");
    $form->add(new Input('name', "Tên", 'text'));
    $form->add(new Input('description', "Mô tả", 'text'));

    $picture = new Fieldset('photo', "Ảnh sản phẩm");
    $picture->add(new Input('caption', "Chú thích", 'text'));
    $picture->add(new Input('image', "Hình ảnh", 'file'));
    $form->add($picture);

    return $form;
}

/**
 * Có thể điền dữ liệu vào form từ nhiều nguồn. Client không cần duyệt từng trường để gán dữ liệu vì form tự xử lý việc đó.
 */
function loadProductData(FormElement $form)
{
    $data = [
        'name' => 'Apple MacBook',
        'description' => 'Một chiếc laptop khá tốt.',
        'photo' => [
            'caption' => 'Ảnh mặt trước.',
            'image' => 'photo1.png',
        ],
    ];

    $form->setData($data);
}

/**
 * Client code làm việc với phần tử form qua interface trừu tượng, nên không cần quan tâm đó là component đơn giản hay cây Composite.
 */
function renderProduct(FormElement $form)
{
    // ..

    echo $form->render();

    // ..
}

$form = getProductForm();
loadProductData($form);
renderProduct($form);
