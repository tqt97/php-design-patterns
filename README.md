# Design Patterns trong PHP

> **Học 23 Design Pattern GoF bằng PHP 8** — từ ý tưởng, cấu trúc class đến ví dụ có thể chạy và chỉnh sửa.

Mỗi pattern có một trang lý thuyết riêng để giải thích bài toán, cách mô hình hóa, lúc nên hoặc không nên áp dụng, và cách phân biệt với pattern gần nhất. Đi tiếp từ `Conceptual` để nắm cấu trúc cốt lõi, rồi xem `Practical` để hiểu cách pattern xuất hiện trong một tình huống cụ thể.

> Đây là repository phục vụ học tập, không phải thư viện production. Một số ví dụ chỉ mô phỏng API hoặc rút gọn logic để làm nổi bật Design Pattern.

## Bắt đầu nhanh

### Yêu cầu

- PHP `^8.0`; nên dùng một nhánh PHP còn được hỗ trợ theo [lịch hỗ trợ chính thức](https://www.php.net/supported-versions.php).
- Composer, nếu muốn cài PHP_CodeSniffer để kiểm tra coding style.

### Chạy một ví dụ

Các ví dụ là script độc lập, không cần autoload class qua Composer:

```bash
php src/tqt97/FactoryMethod/Conceptual/index.php
```

Thay `FactoryMethod/Conceptual` bằng pattern và loại ví dụ bạn muốn chạy. Có thể xem `Output.txt` bên cạnh một số script làm kết quả tham khảo; snapshot không phải kiểm thử tự động và có thể cần cập nhật khi source thay đổi.

### Kiểm tra coding style

```bash
composer install
composer codestyle:check
```

`composer codestyle:fix` chạy PHP_CodeSniffer để tự động sửa một số lỗi định dạng. Hãy xem lại thay đổi sau khi chạy.

## Lộ trình học

1. Mở trang `README.md` của pattern để hiểu vấn đề, cấu trúc, luồng hoạt động và đánh đổi.
2. Đọc `Conceptual/index.php` để nhận diện các participant và cách chúng phối hợp.
3. Đọc `Practical/index.php` để đối chiếu cách áp dụng trong ngữ cảnh cụ thể.
4. Chạy ví dụ, thay đổi một participant hoặc input, rồi quan sát ảnh hưởng.

```text
src/tqt97/<Pattern>/
├── README.md                 # Lý thuyết và hướng dẫn chọn pattern
├── Conceptual/index.php     # Ví dụ cấu trúc tối giản
└── Practical/index.php      # Ví dụ theo ngữ cảnh ứng dụng
```

## Danh mục 23 Design Pattern

### Creational — khởi tạo đối tượng

| Pattern | Ý tưởng chính |
| --- | --- |
| [Abstract Factory](src/tqt97/AbstractFactory/README.md) | Tạo các họ đối tượng tương thích qua một factory abstraction. |
| [Builder](src/tqt97/Builder/README.md) | Xây object phức tạp theo từng bước có tên và kiểm soát invariant. |
| [Factory Method](src/tqt97/FactoryMethod/README.md) | Để lớp con quyết định product mà workflow của lớp cha sử dụng. |
| [Prototype](src/tqt97/Prototype/README.md) | Tạo object bằng cách clone một prototype đã cấu hình. |
| [Singleton](src/tqt97/Singleton/README.md) | Giới hạn instance trong một scope và cung cấp điểm truy cập dùng chung. |

### Structural — tổ chức và kết hợp đối tượng

| Pattern | Ý tưởng chính |
| --- | --- |
| [Adapter](src/tqt97/Adapter/README.md) | Chuyển interface của thành phần có sẵn sang contract client cần. |
| [Bridge](src/tqt97/Bridge/README.md) | Tách abstraction khỏi implementation để hai chiều mở rộng độc lập. |
| [Composite](src/tqt97/Composite/README.md) | Xử lý node đơn và nhóm node qua cùng một abstraction dạng cây. |
| [Decorator](src/tqt97/Decorator/README.md) | Bổ sung hành vi bằng cách bọc object theo từng instance. |
| [Facade](src/tqt97/Facade/README.md) | Cung cấp điểm gọi đơn giản cho một hệ thống con phức tạp. |
| [Flyweight](src/tqt97/Flyweight/README.md) | Chia sẻ intrinsic state để giảm bộ nhớ cho nhiều object tương tự. |
| [Proxy](src/tqt97/Proxy/README.md) | Đứng trước object thật để kiểm soát truy cập, khởi tạo hoặc giao tiếp. |

### Behavioral — phối hợp và phân chia hành vi

| Pattern | Ý tưởng chính |
| --- | --- |
| [Chain of Responsibility](src/tqt97/ChainOfResponsibility/README.md) | Chuyển request qua handler cho đến khi được xử lý hoặc dừng. |
| [Command](src/tqt97/Command/README.md) | Đóng gói request thành object để trì hoãn, lưu, xếp hàng hoặc hoàn tác. |
| [Interpreter](src/tqt97/Interpreter/README.md) | Biểu diễn grammar nhỏ thành cây expression có thể đánh giá. |
| [Iterator](src/tqt97/Iterator/README.md) | Duyệt collection mà không để lộ cấu trúc lưu trữ. |
| [Mediator](src/tqt97/Mediator/README.md) | Điều phối giao tiếp để giảm phụ thuộc trực tiếp giữa các object. |
| [Memento](src/tqt97/Memento/README.md) | Lưu và khôi phục snapshot mà không đưa state vào API của caretaker. |
| [Observer](src/tqt97/Observer/README.md) | Thông báo cho subscriber khi subject phát sự kiện hoặc đổi state. |
| [State](src/tqt97/State/README.md) | Thay đổi hành vi theo state hiện tại và các transition hợp lệ. |
| [Strategy](src/tqt97/Strategy/README.md) | Thay thế các thuật toán cùng mục đích qua một contract. |
| [Template Method](src/tqt97/TemplateMethod/README.md) | Giữ skeleton thuật toán và cho lớp con tùy biến một số bước. |
| [Visitor](src/tqt97/Visitor/README.md) | Thêm operation lên cấu trúc element mà không đặt logic đó vào từng element. |

## Yêu cầu riêng của một số ví dụ

- `Command/Practical`: cần extension SQLite3, quyền ghi trong thư mục và Internet để lấy dữ liệu IMDb. Cấu trúc trang bên ngoài có thể thay đổi.
- `Proxy/Practical`: cần kết nối Internet.
- `ChainOfResponsibility/Practical` và `TemplateMethod/Practical`: cần terminal tương tác và extension `readline`. Không nhập mật khẩu thật; ví dụ hiển thị nội dung đã gõ.
- `Observer/Practical` và `Mediator/Practical`: xóa log cũ rồi tạo lại `log.txt`. Hãy sao lưu log cần giữ trước khi chạy.

## Giới hạn và lưu ý an toàn

- `Strategy/Practical` mô phỏng callback thanh toán; không xác minh chữ ký hoặc trạng thái với nhà cung cấp.
- `FactoryMethod/Practical` không gọi API mạng xã hội và không gửi credential thật.
- `Adapter/Practical` mô phỏng email bằng output, không gọi mail transport.
- `Facade/Practical` chỉ in các bước YouTube/FFmpeg; không tải hay chuyển đổi video.
- `AbstractFactory/Practical` thay placeholder trong template, không thực thi PHP code.
- `Decorator/Practical` dùng Markdown parser tối giản; blacklist không phải XSS sanitizer. Việc escape trong ví dụ không thay thế biện pháp bảo vệ phù hợp với context của ứng dụng thật.
- `ChainOfResponsibility/Practical` dùng tài khoản giả lập; mật khẩu được hash, nhưng terminal vẫn hiển thị ký tự nhập.
- `Command/Practical` dùng SQLite cục bộ và allow-list khi deserialize; chỉ dùng database do chính ví dụ tạo.

## Công nghệ và cấu hình

- PHP 8+
- Composer chỉ quản lý công cụ kiểm tra coding style; các ví dụ hiện chạy độc lập và chưa tổ chức class theo PSR-4 autoload.
- Namespace của các ví dụ: `tqt97\`.

## Tác giả

**TuanTQ** · [GitHub @tqt97](https://github.com/tqt97)
