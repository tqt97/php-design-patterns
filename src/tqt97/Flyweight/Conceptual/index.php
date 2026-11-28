<?php

namespace tqt97\Flyweight\Conceptual;

/**
 * Design Pattern Flyweight.
 * Mục đích: Chia sẻ dữ liệu dùng chung giữa nhiều đối tượng để giảm mức tiêu thụ bộ nhớ.
 * Ví dụ khái niệm minh họa cấu trúc và vai trò các thành phần của mẫu.
 */

/**
 * Flyweight lưu phần trạng thái dùng chung giữa nhiều thực thể nghiệp vụ, gọi là intrinsic trạng thái. Phần trạng thái còn lại, riêng cho từng thực thể, được truyền vào qua tham số phương thức và gọi là extrinsic trạng thái.
 */
class Flyweight
{
    private $sharedState;

    public function __construct($sharedState)
    {
        $this->sharedState = $sharedState;
    }

    public function operation($uniqueState): void
    {
        $s = json_encode($this->sharedState);
        $u = json_encode($uniqueState);
        echo "Flyweight: Trạng thái dùng chung ($s) và trạng thái riêng ($u).\n";
    }
}

/**
 * Flyweight Factory tạo và quản lý các Flyweight, đảm bảo chúng được chia sẻ đúng cách. Khi client yêu cầu, factory trả về instance sẵn có hoặc tạo mới nếu chưa tồn tại.
 */
class FlyweightFactory
{
    /**
     * @var Flyweight[]
     */
    private $flyweights = [];

    public function __construct(array $initialFlyweights)
    {
        foreach ($initialFlyweights as $state) {
            $this->flyweights[$this->getKey($state)] = new Flyweight($state);
        }
    }

    /**
     * Trả về hash dạng chuỗi của Flyweight ứng với trạng thái đã cho.
     */
    private function getKey(array $state): string
    {
        ksort($state);

        return implode("_", $state);
    }

    /**
     * Trả về Flyweight hiện có ứng với trạng thái đã cho, hoặc tạo mới nếu chưa có.
     */
    public function getFlyweight(array $sharedState): Flyweight
    {
        $key = $this->getKey($sharedState);

        if (!isset($this->flyweights[$key])) {
            echo "FlyweightFactory: Không tìm thấy Flyweight, đang tạo mới.\n";
            $this->flyweights[$key] = new Flyweight($sharedState);
        } else {
            echo "FlyweightFactory: Tái sử dụng Flyweight hiện có.\n";
        }

        return $this->flyweights[$key];
    }

    public function listFlyweights(): void
    {
        $count = count($this->flyweights);
        echo "\nFlyweightFactory: Hiện có $count Flyweight:\n";
        foreach ($this->flyweights as $key => $flyweight) {
            echo $key . "\n";
        }
    }
}

/**
 * Client code thường tạo sẵn một nhóm Flyweight ở giai đoạn khởi tạo ứng dụng.
 */
$factory = new FlyweightFactory([
    ["Chevrolet", "Camaro2018", "hồng"],
    ["Mercedes Benz", "C300", "đen"],
    ["Mercedes Benz", "C500", "đỏ"],
    ["BMW", "M5", "đỏ"],
    ["BMW", "X6", "trắng"],
    // ...
]);
$factory->listFlyweights();

// ...

function addCarToPoliceDatabase(
    FlyweightFactory $ff,
    $plates,
    $owner,
    $brand,
    $model,
    $color
) {
    echo "\nClient: Đang thêm xe vào database.\n";
    $flyweight = $ff->getFlyweight([$brand, $model, $color]);

    // Client lưu hoặc tính extrinsic state rồi truyền vào các phương thức của Flyweight.
    $flyweight->operation([$plates, $owner]);
}

addCarToPoliceDatabase(
    $factory,
    "CL234IR",
    "James Doe",
    "BMW",
    "M5",
    "đỏ",
);

addCarToPoliceDatabase(
    $factory,
    "CL234IR",
    "James Doe",
    "BMW",
    "X1",
    "đỏ",
);

$factory->listFlyweights();
