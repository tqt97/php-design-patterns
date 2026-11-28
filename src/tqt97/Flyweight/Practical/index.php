<?php

namespace tqt97\Flyweight\Practical;

/**
 * Design Pattern Flyweight.
 * Mục đích: Chia sẻ dữ liệu dùng chung giữa nhiều đối tượng để giảm mức tiêu thụ bộ nhớ.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Flyweight object đại diện cho dữ liệu được nhiều đối tượng Cat chia sẻ, như giống, màu sắc và kết cấu.
 */
class CatVariation
{
    /**
     * Đây là intrinsic trạng thái.
     */
    private $breed;

    private $image;

    private $color;

    private $texture;

    private $fur;

    private $size;

    public function __construct(
        string $breed,
        string $image,
        string $color,
        string $texture,
        string $fur,
        string $size
    ) {
        $this->breed = $breed;
        $this->image = $image;
        $this->color = $color;
        $this->texture = $texture;
        $this->fur = $fur;
        $this->size = $size;
    }

    /**
     * Tìm intrinsic state theo tên field, không cung cấp setter để các Cat dùng chung variation bất biến.
     */
    public function matches(string $key, $value): ?bool
    {
        if (!in_array($key, ['breed', 'image', 'color', 'texture', 'fur', 'size'], true)) {
            return null;
        }

        return $this->$key === $value;
    }

    /**
     * Phương thức này hiển thị thông tin mèo và nhận extrinsic state qua tham số; phần trạng thái còn lại nằm trong các trường của Flyweight. Có thể thắc mắc vì sao logic chính của Cat nằm trong CatVariation thay vì Cat. Trong thực tế, Flyweight có thể được áp dụng từ đầu hoặc đưa vào ứng dụng hiện có khi gặp vấn đề thiếu RAM. Ở trường hợp thứ hai, cấu trúc lớp có thể giống ví dụ này: dữ liệu ban đầu nằm hết trong Cat rồi được tách ra. Nếu thiết kế Flyweight từ đầu, tên lớp có thể khác, chẳng hạn Cat và CatContext. Lý do hành vi chính nên nằm trong Flyweight là ứng dụng có thể không cần lớp Context; dữ liệu ngữ cảnh có thể nằm trong array hoặc cấu trúc dữ liệu hiệu quả khác, nên Flyweight là nơi phù hợp để đặt các phương thức.
     */
    public function renderProfile(string $name, string $age, string $owner)
    {
        echo "= $name =\n";
        echo "Tuổi: $age\n";
        echo "Chủ nuôi: $owner\n";
        echo "Giống: $this->breed\n";
        echo "Ảnh: $this->image\n";
        echo "Màu sắc: $this->color\n";
        echo "Hoa văn: $this->texture\n";
    }
}

/**
 * Context lưu dữ liệu riêng của từng mèo. Lớp Context riêng là tùy chọn và không phải lúc nào cũng phù hợp; dữ liệu có thể nằm trong cấu trúc lớn của client code rồi được truyền vào Flyweight khi cần.
 */
class Cat
{
    /**
     * Đây là extrinsic trạng thái.
     */
    public $name;

    public $age;

    public $owner;

    /**
     * @var CatVariation
     */
    private $variation;

    public function __construct(string $name, string $age, string $owner, CatVariation $variation)
    {
        $this->name = $name;
        $this->age = $age;
        $this->owner = $owner;
        $this->variation = $variation;
    }

    /**
     * Vì Context không sở hữu toàn bộ trạng thái của mình, đôi khi cần thêm helper method để tiện xử lý, chẳng hạn so sánh nhiều Context object.
     */
    public function matches(array $query): bool
    {
        foreach ($query as $key => $value) {
            if (property_exists($this, $key)) {
                if ($this->$key != $value) {
                    return false;
                }
            } else {
                $matchesVariation = $this->variation->matches($key, $value);
                if ($matchesVariation !== true) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Context có thể cung cấp shortcut method để ủy quyền việc thực thi cho Flyweight. Đây có thể là các phương thức cũ được chuyển sang Flyweight khi tái cấu trúc sang pattern này.
     */
    public function render(): void
    {
        $this->variation->renderProfile($this->name, $this->age, $this->owner);
    }
}

/**
 * Flyweight Factory lưu cả Context lẫn Flyweight object, qua đó che giấu pattern Flyweight khỏi client.
 */
class CatDataBase
{
    /**
     * Danh sách đối tượng mèo (Context).
     */
    private $cats = [];

    /**
     * Danh sách biến thể mèo (Flyweight).
     */
    private $variations = [];

    /**
     * Khi thêm mèo vào database, trước tiên tìm biến thể mèo đã tồn tại.
     */
    public function addCat(
        string $name,
        string $age,
        string $owner,
        string $breed,
        string $image,
        string $color,
        string $texture,
        string $fur,
        string $size
    ) {
        $variation =
            $this->getVariation($breed, $image, $color, $texture, $fur, $size);
        $this->cats[] = new Cat($name, $age, $owner, $variation);
        echo "CatDataBase: Đã thêm mèo ($name, $breed).\n";
    }

    /**
     * Tìm biến thể hiện có (Flyweight) theo dữ liệu đã cho hoặc tạo mới nếu chưa có.
     */
    public function getVariation(
        string $breed,
        string $image,
        $color,
        string $texture,
        string $fur,
        string $size
    ): CatVariation {
        $key = $this->getKey([$breed, $image, $color, $texture, $fur, $size]);

        if (!isset($this->variations[$key])) {
            $this->variations[$key] =
                new CatVariation($breed, $image, $color, $texture, $fur, $size);
        }

        return $this->variations[$key];
    }

    /**
     * Hàm này tạo khóa array duy nhất.
     */
    private function getKey(array $data): string
    {
        return hash('sha256', serialize($data));
    }

    /**
     * Tìm mèo trong database theo tham số truy vấn.
     */
    public function findCat(array $query)
    {
        foreach ($this->cats as $cat) {
            if ($cat->matches($query)) {
                return $cat;
            }
        }
        echo "CatDataBase: Không tìm thấy kết quả phù hợp.";
    }
}

/**
 * Client code.
 */
$db = new CatDataBase();

echo "Client: Cùng xem dữ liệu trong \"cats.csv\".\n";

// Để thấy rõ tác động của pattern, hãy dùng database lớn với vài triệu bản ghi.
// Bạn có thể thử thay đổi code để quan sát mức độ ảnh hưởng của pattern.
// Hãy tự thử nghiệm để thấy rõ hơn hiệu quả của pattern.
$handle = fopen(__DIR__ . "/cats.csv", "r");
$row = 0;
$columns = [];
while (($data = fgetcsv($handle, 4096, ',', '"', '\\')) !== false) {
    if ($row == 0) {
        for ($c = 0; $c < count($data); $c++) {
            $columnIndex = $c;
            $columnKey = strtolower($data[$c]);
            $columns[$columnKey] = $columnIndex;
        }
        $row++;
        continue;
    }

    $db->addCat(
        $data[$columns['name']],
        $data[$columns['age']],
        $data[$columns['owner']],
        $data[$columns['breed']],
        $data[$columns['image']],
        $data[$columns['color']],
        $data[$columns['texture']],
        $data[$columns['fur']],
        $data[$columns['size']],
    );
    $row++;
}
fclose($handle);

// ...

echo "\nClient: Tìm mèo có tên \"Siri\".\n";
$cat = $db->findCat(['name' => "Siri"]);
if ($cat) {
    $cat->render();
}

echo "\nClient: Tìm mèo có tên \"Bob\".\n";
$cat = $db->findCat(['name' => "Bob"]);
if ($cat) {
    $cat->render();
}
