# 🧩 Design Patterns trong PHP

> **23 GoF Design Patterns · PHP 8+ · Ví dụ chạy độc lập**
>
> Học cách nhận diện bài toán, hiểu cấu trúc và thử từng Design Pattern qua ví dụ PHP ngắn gọn — từ mô hình `Conceptual` đến tình huống `Practical`.

[![PHP 8+](https://img.shields.io/badge/PHP-8%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Design Patterns](https://img.shields.io/badge/GoF-23%20patterns-2563EB)](#danh-muc-pattern)
[![PSR-12](https://img.shields.io/badge/code%20style-PSR--12-4B8BBE)](https://www.php-fig.org/psr/psr-12/)

Mỗi pattern có trang hướng dẫn riêng về vấn đề cần giải quyết, cách mô hình hóa, trade-off và cách phân biệt với pattern gần nhất. Bắt đầu với `Conceptual` để nắm cấu trúc cốt lõi, sau đó khám phá `Practical` để xem pattern trong một tình huống cụ thể.

> 📚 Repository này dành cho học tập, không phải thư viện production. Một số ví dụ mô phỏng API hoặc rút gọn logic để làm rõ Design Pattern.

**[Bắt đầu nhanh](#bat-dau-nhanh)** · **[Lộ trình học](#lo-trinh-hoc)** · **[Danh mục pattern](#danh-muc-pattern)** · **[Lưu ý an toàn](#gioi-han-an-toan)**

<a id="bat-dau-nhanh"></a>
## 🚀 Bắt đầu nhanh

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

<a id="lo-trinh-hoc"></a>
## 🗺️ Lộ trình học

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

<a id="danh-muc-pattern"></a>
## 📚 Danh mục 23 Design Pattern

Chọn một nhóm để khám phá:

**[Creational](#creational)** · **[Structural](#structural)** · **[Behavioral](#behavioral)**

> Cột **Ví dụ ứng dụng** minh họa tình huống pattern có thể phù hợp. Đánh giá độ khó, mức độ thường gặp và rủi ro mang tính định tính; hiệu quả phụ thuộc bài toán, cách triển khai và kiến trúc hệ thống.

**Thang đánh giá:** Độ khó gồm *Dễ*, *Trung bình*, *Khó* (mức effort triển khai đúng và bảo trì). Mức độ áp dụng gồm *Rất thường*, *Thường*, *Tùy tình huống*, *Ít gặp* trong codebase ứng dụng nói chung. **Hiệu quả** nêu lợi ích chính, không phải benchmark hiệu năng; **Rủi ro** nêu cạm bẫy thường gặp.

<a id="creational"></a>
### 🏗️ Creational — khởi tạo đối tượng

| Pattern | Cốt lõi | Ví dụ ứng dụng | Độ khó | Mức độ áp dụng | Hiệu quả chính | Rủi ro chính |
| --- | --- | --- | --- | --- | --- | --- |
| [Abstract Factory](src/tqt97/AbstractFactory/README.md) | Tạo các họ sản phẩm liên quan mà không phụ thuộc lớp cụ thể. | Tạo bộ nút và hộp thoại đồng nhất cho từng nền tảng. | Trung bình | Tùy tình huống | Giữ các sản phẩm trong cùng họ tương thích. | Thêm loại sản phẩm mới có thể buộc sửa mọi factory. |
| [Builder](src/tqt97/Builder/README.md) | Tách quy trình dựng object phức tạp khỏi biểu diễn cuối cùng. | Dựng báo cáo với các phần tùy chọn và kiểm tra dữ liệu bắt buộc. | Trung bình | Rất thường | Dễ đọc lời gọi tạo object nhiều tham số hoặc bước. | Tăng số class; dư thừa với object đơn giản. |
| [Factory Method](src/tqt97/FactoryMethod/README.md) | Khai báo điểm tạo sản phẩm để lớp con quyết định lớp cụ thể. | Framework để trang con chọn loại nút cần tạo. | Dễ | Thường | Giảm phụ thuộc của workflow vào lớp sản phẩm cụ thể. | Tạo thêm lớp con chỉ để thay đổi bước khởi tạo. |
| [Prototype](src/tqt97/Prototype/README.md) | Tạo object mới bằng cách sao chép một object mẫu đã cấu hình. | Nhân bản campaign email mẫu rồi chỉnh nội dung riêng. | Trung bình | Tùy tình huống | Tránh dựng lại cấu hình phức tạp từ đầu. | Shallow copy có thể giữ chung object mutable hoặc reference ngoài ý muốn. |
| [Singleton](src/tqt97/Singleton/README.md) | Đảm bảo một instance duy nhất trong phạm vi xác định và cung cấp điểm truy cập đến nó. | Chia sẻ một registry trong vòng đời application container. | Dễ | Thường (legacy) | Dùng chung một tài nguyên cần duy nhất trong scope. | Global state làm tăng coupling, khó test và quản lý lifecycle. |

<a id="structural"></a>
### 🧱 Structural — tổ chức và kết hợp đối tượng

| Pattern | Cốt lõi | Ví dụ ứng dụng | Độ khó | Mức độ áp dụng | Hiệu quả chính | Rủi ro chính |
| --- | --- | --- | --- | --- | --- | --- |
| [Adapter](src/tqt97/Adapter/README.md) | Chuyển interface sẵn có sang contract mà client mong đợi. | Tích hợp thư viện cũ trả Fahrenheit vào hệ thống dùng Celsius. | Dễ | Rất thường | Cô lập khác biệt giữa hệ thống và thư viện ngoài. | Adapter có thể che khuất khác biệt ngữ nghĩa hoặc lỗi dữ liệu. |
| [Bridge](src/tqt97/Bridge/README.md) | Tách abstraction khỏi implementation để hai phía thay đổi độc lập. | Kết hợp nhiều loại điều khiển từ xa với TV hoặc radio. | Khó | Tùy tình huống | Tránh bùng nổ subclass khi có nhiều chiều biến thể. | Trừu tượng hóa quá sớm làm cấu trúc khó theo dõi. |
| [Composite](src/tqt97/Composite/README.md) | Tổ chức object thành cây và xử lý node đơn, nhóm qua cùng interface. | Tính kích thước file hoặc tổng kích thước thư mục. | Trung bình | Thường | Client xử lý đồng nhất node đơn và nhóm node. | Khó áp đặt quy tắc riêng cho từng loại node qua interface chung. |
| [Decorator](src/tqt97/Decorator/README.md) | Gắn thêm hành vi cho object bằng các wrapper có cùng interface. | Bổ sung nén và mã hóa cho luồng đọc/ghi dữ liệu. | Trung bình | Rất thường | Kết hợp hành vi linh hoạt mà không tạo nhiều subclass. | Nhiều lớp bọc gây khó đọc thứ tự và luồng gọi. |
| [Facade](src/tqt97/Facade/README.md) | Cung cấp interface đơn giản để điều phối một hệ thống con. | Điều phối xác thực giỏ hàng, tồn kho và thanh toán khi checkout. | Dễ | Rất thường | Đơn giản hóa điểm vào cho use case phổ biến. | Facade phình thành lớp trung tâm nếu ôm quá nhiều nghiệp vụ. |
| [Flyweight](src/tqt97/Flyweight/README.md) | Chia sẻ state dùng chung giữa nhiều object, giữ state riêng bên ngoài. | Hiển thị lượng lớn cây bằng dữ liệu loài được chia sẻ. | Khó | Ít gặp | Giảm đáng kể bộ nhớ khi có nhiều object tương tự. | Tách intrinsic/extrinsic state làm code và quản lý dữ liệu phức tạp hơn. |
| [Proxy](src/tqt97/Proxy/README.md) | Đại diện cho object khác để kiểm soát cách truy cập nó. | Tải chi tiết hóa đơn khi cần và kiểm tra quyền trước khi đọc. | Trung bình | Thường | Thêm lazy loading, cache hoặc kiểm soát truy cập trong suốt với client. | Proxy có thể thêm độ trễ, lỗi ẩn hoặc cache lỗi thời. |

<a id="behavioral"></a>
### 🔄 Behavioral — phối hợp và phân chia hành vi

| Pattern | Cốt lõi | Ví dụ ứng dụng | Độ khó | Mức độ áp dụng | Hiệu quả chính | Rủi ro chính |
| --- | --- | --- | --- | --- | --- | --- |
| [Chain of Responsibility](src/tqt97/ChainOfResponsibility/README.md) | Chuyển request qua chuỗi handler; mỗi handler xử lý hoặc chuyển tiếp. | Middleware lần lượt xác thực, giới hạn tần suất rồi phân quyền HTTP request. | Trung bình | Rất thường | Tách các bước xử lý và cho phép dừng/chuyển tiếp linh hoạt. | Request có thể không được xử lý nếu chuỗi thiếu handler phù hợp. |
| [Command](src/tqt97/Command/README.md) | Đóng gói request thành object để gọi, xếp hàng hoặc ghi nhận thực thi. | Worker xử lý command gửi email sau khi giao diện tạo yêu cầu. | Trung bình | Thường | Tách nơi phát yêu cầu khỏi nơi thực thi; hỗ trợ queue/retry. | Tăng số class; retry cần xử lý idempotency và lỗi một cách tường minh. |
| [Interpreter](src/tqt97/Interpreter/README.md) | Biểu diễn grammar thành cấu trúc có thể diễn giải trên một context. | Phân tích bộ lọc đơn hàng như `total > 100 AND status = 'paid'`. | Khó | Ít gặp | Dễ mở rộng grammar nhỏ, chuyên biệt cho miền nghiệp vụ. | Cây class phình nhanh; không phù hợp grammar phức tạp hoặc tổng quát. |
| [Iterator](src/tqt97/Iterator/README.md) | Duyệt tuần tự các phần tử mà không để lộ cách collection lưu trữ. | Duyệt kết quả đơn hàng phân trang từ database. | Dễ | Rất thường | Chuẩn hóa cách duyệt và có thể trì hoãn tải dữ liệu. | Quản lý trạng thái iterator hoặc tài nguyên mở dễ gây lỗi nếu vòng đời không rõ. |
| [Mediator](src/tqt97/Mediator/README.md) | Tập trung điều phối tương tác giữa các object liên quan. | Form đặt chuyến bay cập nhật giá và chỗ khi ngày bay thay đổi. | Trung bình | Tùy tình huống | Giảm phụ thuộc trực tiếp giữa các component. | Mediator dễ trở thành “god object” chứa quá nhiều điều phối. |
| [Memento](src/tqt97/Memento/README.md) | Chụp và khôi phục state mà không làm lộ chi tiết nội bộ của object. | Lưu lịch sử snapshot để hỗ trợ undo trong trình soạn thảo. | Trung bình | Thường | Hỗ trợ undo/rollback mà vẫn đóng gói state. | Snapshot tốn bộ nhớ; cần cân nhắc vòng đời và dữ liệu nhạy cảm. |
| [Observer](src/tqt97/Observer/README.md) | Thông báo các subscriber khi subject đổi state hoặc phát sự kiện. | Khi đơn được xác nhận, cập nhật kho và gửi thông báo. | Trung bình | Rất thường | Thêm subscriber mà ít sửa publisher. | Luồng xử lý khó lần theo; subscriber lỗi hoặc thứ tự chạy có thể gây bất ngờ. |
| [State](src/tqt97/State/README.md) | Đóng gói hành vi phụ thuộc state và các chuyển đổi hợp lệ. | Quản lý vòng đời đơn hàng từ chờ thanh toán đến hoàn tất hoặc hủy. | Trung bình | Thường | Gom luật theo state, giảm điều kiện rẽ nhánh lồng nhau. | Số state class tăng; chuyển đổi không được kiểm soát có thể tạo trạng thái sai. |
| [Strategy](src/tqt97/Strategy/README.md) | Đóng gói các thuật toán có thể thay thế qua cùng một contract. | Chọn cách tính phí giao hàng tiêu chuẩn hoặc giao nhanh. | Dễ | Rất thường | Thay thuật toán mà không sửa phần sử dụng chính. | Tạo abstraction dư thừa nếu chỉ có một thuật toán ổn định. |
| [Template Method](src/tqt97/TemplateMethod/README.md) | Cố định khung thuật toán, cho phép lớp con tùy biến một số bước. | Importer giữ quy trình chung nhưng dùng parser riêng cho CSV và XML. | Trung bình | Thường | Tái sử dụng thứ tự xử lý chung, cho phép thay bước cụ thể. | Phụ thuộc inheritance; hook tùy biến có thể làm workflow khó hiểu. |
| [Visitor](src/tqt97/Visitor/README.md) | Tách operation khỏi các element trong cấu trúc object ổn định. | Thêm export SQL hoặc tính metrics trên các node của AST. | Khó | Tùy tình huống | Thêm operation mới mà không nhồi logic vào element. | Thêm loại element mới buộc cập nhật visitor; dispatch và coupling tăng. |

## ⚙️ Yêu cầu riêng của một số ví dụ

- `Command/Practical`: cần extension SQLite3, quyền ghi trong thư mục và Internet để lấy dữ liệu IMDb. Cấu trúc trang bên ngoài có thể thay đổi.
- `Proxy/Practical`: cần kết nối Internet.
- `ChainOfResponsibility/Practical` và `TemplateMethod/Practical`: cần terminal tương tác và extension `readline`. Không nhập mật khẩu thật; ví dụ hiển thị nội dung đã gõ.
- `Observer/Practical` và `Mediator/Practical`: xóa log cũ rồi tạo lại `log.txt`. Hãy sao lưu log cần giữ trước khi chạy.

<a id="gioi-han-an-toan"></a>
## 🛡️ Giới hạn và lưu ý an toàn

- `Strategy/Practical` mô phỏng callback thanh toán; không xác minh chữ ký hoặc trạng thái với nhà cung cấp.
- `FactoryMethod/Practical` không gọi API mạng xã hội và không gửi credential thật.
- `Adapter/Practical` mô phỏng email bằng output, không gọi mail transport.
- `Facade/Practical` chỉ in các bước YouTube/FFmpeg; không tải hay chuyển đổi video.
- `AbstractFactory/Practical` thay placeholder trong template, không thực thi PHP code.
- `Decorator/Practical` dùng Markdown parser tối giản; blacklist không phải XSS sanitizer. Việc escape trong ví dụ không thay thế biện pháp bảo vệ phù hợp với context của ứng dụng thật.
- `ChainOfResponsibility/Practical` dùng tài khoản giả lập; mật khẩu được hash, nhưng terminal vẫn hiển thị ký tự nhập.
- `Command/Practical` dùng SQLite cục bộ và allow-list khi deserialize; chỉ dùng database do chính ví dụ tạo.

## 🧰 Công nghệ và cấu hình

- PHP 8+
- Composer chỉ quản lý công cụ kiểm tra coding style; các ví dụ hiện chạy độc lập và chưa tổ chức class theo PSR-4 autoload.
- Namespace của các ví dụ: `tqt97\`.

## 👋 Tác giả

**TuanTQ** · [GitHub @tqt97](https://github.com/tqt97)
