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

> Cột **GoF Intent** dịch sát phần *Intent* trong [Design Patterns của Gamma, Helm, Johnson và Vlissides](https://www.pearson.com/en-us/subject-catalog/p/design-patterns-elements-of-reusable-object-oriented-software/P200000009480). Đây là mục đích định nghĩa pattern, không phải hướng dẫn áp dụng. **Ví dụ ứng dụng**, độ khó, mức độ thường gặp, hiệu quả và rủi ro là nội dung diễn giải thêm của repository.

**Thang đánh giá:** Độ khó là công sức cần để hiểu, triển khai đúng và bảo trì (*Dễ*, *Trung bình*, *Khó*). Mức độ thường gặp là ước lượng định tính, không phải thống kê ngành (*Rất thường*, *Thường*, *Tùy tình huống*, *Ít gặp*). **Hiệu quả** nêu lợi ích thiết kế, không phải benchmark tốc độ; **Rủi ro** nêu cạm bẫy thường gặp.

<a id="creational"></a>

### 🏗️ Creational — khởi tạo đối tượng

| Pattern | GoF Intent — dịch sát nghĩa | Ví dụ ứng dụng | Độ khó | Mức độ thường gặp | Hiệu quả chính | Rủi ro chính |
| --- | --- | --- | --- | --- | --- | --- |
| [Abstract Factory](src/tqt97/AbstractFactory/README.md) | Cung cấp một giao diện (interface) để tạo các họ đối tượng (object) có liên quan hoặc phụ thuộc nhau, mà không chỉ rõ các lớp (class) cụ thể. | Chọn bộ giao diện Windows hoặc macOS; nút và hộp thoại được tạo từ cùng một bộ. | Trung bình | Tùy tình huống | Một lựa chọn factory tạo ra cả bộ sản phẩm tương thích. | Thêm một loại sản phẩm mới thường phải cập nhật mọi factory cụ thể. |
| [Builder](src/tqt97/Builder/README.md) | Tách quá trình xây dựng một object phức tạp khỏi cách biểu diễn object đó, để cùng một quá trình xây dựng có thể tạo ra các cách biểu diễn khác nhau. | Dùng cùng dữ liệu và các bước tạo báo cáo để xuất thành HTML hoặc PDF. | Trung bình | Rất thường | Các lựa chọn có tên rõ ràng; điều kiện hợp lệ được kiểm tra tại một điểm. | Tạo thêm builder không cần thiết cho object đơn giản; builder có thể cho phép trạng thái dở dang nếu không kiểm tra. |
| [Factory Method](src/tqt97/FactoryMethod/README.md) | Định nghĩa một giao diện để tạo object nhưng để các lớp con quyết định sẽ khởi tạo class nào; nhờ đó, lớp có thể trì hoãn việc khởi tạo cho lớp con. | Framework định nghĩa quy trình tạo giao diện; lớp con chọn loại nút phù hợp với nền tảng. | Trung bình | Thường | Mở rộng loại sản phẩm mà không sửa quy trình trong lớp cha. | Dùng kế thừa chỉ để thay constructor có thể làm hệ thống nhiều lớp khó theo dõi. |
| [Prototype](src/tqt97/Prototype/README.md) | Chỉ định loại object cần tạo bằng một instance nguyên mẫu, rồi tạo object mới bằng cách sao chép nguyên mẫu đó. | Nhân bản campaign email đã có bố cục, rồi đổi nội dung và người nhận. | Trung bình | Tùy tình huống | Tái sử dụng nhanh cấu hình mẫu phức tạp. | Phải xác định rõ dữ liệu nào được dùng chung và dữ liệu nào cần sao chép sâu để tránh hai bản làm thay đổi lẫn nhau. |
| [Singleton](src/tqt97/Singleton/README.md) | Bảo đảm một lớp chỉ có một instance và cung cấp một điểm truy cập toàn cục đến instance đó. | Một bộ quản lý cấu hình có đúng một instance trong phạm vi process. | Trung bình | Tùy tình huống (ít khuyến nghị) | Tránh tạo nhiều object cạnh tranh trong phạm vi đã chọn. | Truy cập static/toàn cục tạo dependency ẩn, khó thay thế khi kiểm thử và dễ sai vòng đời trong worker chạy lâu dài. |

<a id="structural"></a>

### 🧱 Structural — tổ chức và kết hợp đối tượng

| Pattern | GoF Intent — dịch sát nghĩa | Ví dụ ứng dụng | Độ khó | Mức độ thường gặp | Hiệu quả chính | Rủi ro chính |
| --- | --- | --- | --- | --- | --- | --- |
| [Adapter](src/tqt97/Adapter/README.md) | Chuyển giao diện (interface) của một lớp (class) thành giao diện khác mà client mong đợi; nhờ đó, các lớp có giao diện không tương thích vẫn có thể làm việc cùng nhau. | Bọc API thời tiết trả Fahrenheit dạng chuỗi để ứng dụng nhận Celsius dạng số theo interface riêng. | Dễ | Rất thường | Chuyển đổi API tại một biên; phần còn lại của ứng dụng không phụ thuộc nhà cung cấp. | Chuyển đổi thiếu trường hợp lỗi hoặc sai ngữ nghĩa có thể làm dữ liệu sai âm thầm. |
| [Bridge](src/tqt97/Bridge/README.md) | Tách phần trừu tượng (abstraction) khỏi cách hiện thực hóa (implementation) để hai phần có thể biến đổi độc lập. | Báo cáo có nhiều loại nội dung và nhiều định dạng xuất; ghép `Report` với `Renderer` thay vì tạo class cho từng cặp. | Khó | Tùy tình huống | Số lớp không tăng theo mọi tổ hợp biến thể; hai hierarchy phát triển riêng. | Tốn công thiết kế abstraction/implementation; không đáng nếu chỉ có một chiều thay đổi. |
| [Composite](src/tqt97/Composite/README.md) | Ghép các đối tượng thành cấu trúc cây để biểu diễn quan hệ toàn thể–bộ phận; cho phép client xử lý đối tượng đơn và nhóm đối tượng theo cùng một cách. | File và thư mục cùng hỗ trợ `size()`; thư mục tính tổng đệ quy từ các phần tử con. | Trung bình | Thường | Phần code gọi không phải tự phân biệt node cuối và nhóm hay tự viết đệ quy. | Interface chung có thể ép node cuối nhận thao tác không phù hợp hoặc làm chính sách con khó kiểm soát. |
| [Decorator](src/tqt97/Decorator/README.md) | Gắn thêm trách nhiệm cho một đối tượng một cách linh hoạt; cung cấp cách mở rộng chức năng thay thế cho việc tạo lớp con. | Bọc luồng lưu trữ để ghi log, nén rồi mã hóa dữ liệu theo nhu cầu. | Trung bình | Rất thường | Ghép trách nhiệm linh hoạt lúc chạy, tránh subclass cho mọi tổ hợp. | Thứ tự wrapper ảnh hưởng kết quả; nhiều lớp bọc làm debug và cấu hình khó hơn. |
| [Facade](src/tqt97/Facade/README.md) | Cung cấp một interface thống nhất cho một tập interface trong subsystem; định nghĩa interface cấp cao hơn để subsystem dễ sử dụng. | `CheckoutService` cung cấp thao tác checkout, gọi các service riêng để xác thực giỏ hàng, giữ tồn kho, tính phí và tạo đơn. | Dễ | Rất thường | Đưa ra một điểm vào rõ ràng trong khi subsystem vẫn độc lập. | Nếu facade chứa luôn nghiệp vụ và mọi chức năng, nó thành lớp điều phối khổng lồ. |
| [Flyweight](src/tqt97/Flyweight/README.md) | Dùng chia sẻ để hỗ trợ hiệu quả số lượng lớn đối tượng nhỏ, chi tiết (fine-grained). | Bản đồ hiển thị hàng triệu cây: chia sẻ texture/loài, còn tọa độ và tuổi thuộc từng cây. | Khó | Ít gặp | Giảm bộ nhớ bằng cách lưu một lần state dùng chung. | Tách state và truyền state riêng khi dùng làm code khó hiểu; lợi ích không đáng nếu số object ít. |
| [Proxy](src/tqt97/Proxy/README.md) | Cung cấp một đối tượng đại diện hoặc giữ chỗ cho một đối tượng khác để kiểm soát quyền truy cập vào đối tượng đó. | `InvoiceProxy` kiểm tra quyền rồi mới tải chi tiết hóa đơn từ repository. | Trung bình | Thường | Gom kiểm soát trước lời gọi mà không sửa client hoặc object thật. | Proxy có thể che chi phí mạng/cache, trả dữ liệu cũ hoặc tạo lớp kiểm soát bảo mật không đầy đủ. |

<a id="behavioral"></a>

### 🔄 Behavioral — phối hợp và phân chia hành vi

| Pattern | GoF Intent — dịch sát nghĩa | Ví dụ ứng dụng | Độ khó | Mức độ thường gặp | Hiệu quả chính | Rủi ro chính |
| --- | --- | --- | --- | --- | --- | --- |
| [Chain of Responsibility](src/tqt97/ChainOfResponsibility/README.md) | Tránh ghép chặt bên gửi request với bên nhận bằng cách cho nhiều object cơ hội xử lý request; nối các object nhận thành chuỗi và chuyển request dọc chuỗi cho đến khi có object xử lý nó. | Yêu cầu trợ giúp về một nút giao diện được chuyển từ nút đó lên hộp thoại rồi tới cửa sổ cha, cho đến nơi có thông tin phù hợp. | Trung bình | Rất thường | Thêm, bỏ hoặc sắp xếp bước mà không gom mọi nhánh vào controller. | Thứ tự handler làm thay đổi kết quả; request có thể lọt qua nếu thiếu handler/fallback. |
| [Command](src/tqt97/Command/README.md) | Đóng gói một request thành object; nhờ đó, có thể tham số hóa client bằng các request khác nhau, xếp hàng hoặc ghi log request, và hỗ trợ các thao tác có thể hoàn tác. | Giao diện tạo `SendEmailCommand`; worker xếp hàng, xử lý sau và lưu trạng thái gửi. | Trung bình | Thường | Yêu cầu trở thành dữ liệu có thể trì hoãn, xếp hàng và ghi log. | Khi command được lưu/xếp hàng, cần quy định cách lưu và khôi phục dữ liệu, xử lý lỗi và ngăn thực thi lặp ngoài ý muốn. Tạo class riêng cho thao tác tầm thường gây thêm boilerplate. |
| [Interpreter](src/tqt97/Interpreter/README.md) | Với một ngôn ngữ, định nghĩa cách biểu diễn ngữ pháp (grammar) cùng một interpreter dùng cách biểu diễn đó để diễn giải các câu trong ngôn ngữ. | Chuyển `total > 100 AND status = 'paid'` thành cây cú pháp (AST), rồi đánh giá biểu thức trên từng đơn hàng. | Khó | Ít gặp | Quy tắc miền có cấu trúc, có thể kiểm tra và mở rộng theo grammar. | Không dùng `eval`; grammar lớn làm số node và quy tắc phân tích tăng nhanh, nên cân nhắc parser chuyên dụng. |
| [Iterator](src/tqt97/Iterator/README.md) | Cung cấp cách truy cập tuần tự các phần tử của một đối tượng tập hợp (aggregate object) mà không để lộ cách biểu diễn bên trong nó. | Duyệt từng trang đơn hàng từ database mà không tải toàn bộ kết quả vào bộ nhớ. | Dễ | Rất thường (thường qua thư viện) | Che cách lưu trữ và cho phép duyệt tuần tự hoặc tải dữ liệu khi cần. | Cần quy định rõ trạng thái duyệt, đóng tài nguyên mở và hành vi nếu tập hợp đổi trong lúc duyệt. |
| [Mediator](src/tqt97/Mediator/README.md) | Định nghĩa một object đóng gói cách một tập object tương tác. Mediator giảm liên kết bằng cách ngăn các object tham chiếu tường minh lẫn nhau và cho phép thay đổi cách chúng tương tác độc lập. | Trong form đặt vé, các trường báo mediator; mediator điều phối cập nhật giá, chỗ trống và trạng thái nút xác nhận. | Trung bình | Tùy tình huống | Giảm liên kết nhiều-nhiều giữa các component. | Mediator dễ phình thành “god object”; chỉ chuyển dependency mà không chia trách nhiệm rõ. |
| [Memento](src/tqt97/Memento/README.md) | Không vi phạm tính đóng gói, chụp và đưa state bên trong object ra bên ngoài để sau này có thể khôi phục object về state đó. | Editor tạo snapshot trước thao tác lớn; history lưu snapshot và yêu cầu editor khôi phục khi undo. | Trung bình | Tùy tình huống | Bảo toàn đóng gói state khi quản lý lịch sử thay đổi. | Snapshot lớn làm tăng bộ nhớ; phải giới hạn lịch sử và tránh lưu dữ liệu nhạy cảm ngoài ý muốn. |
| [Observer](src/tqt97/Observer/README.md) | Định nghĩa quan hệ một-nhiều giữa các object, để khi một object đổi state, mọi object phụ thuộc được tự động thông báo và cập nhật. | Khi đơn được xác nhận, các subscriber tự nhận thông báo để cập nhật kho, ghi log và gửi email. | Trung bình | Rất thường | Thêm bên nhận mới mà ít sửa nơi phát sự kiện. | Khó lần theo luồng xử lý; cần xác định rõ xử lý đồng bộ hay nền, thứ tự, lỗi và thời điểm hủy đăng ký. |
| [State](src/tqt97/State/README.md) | Cho phép object thay đổi hành vi khi state nội bộ của nó thay đổi; object đó sẽ có vẻ như đã đổi class. | Đơn `Pending` cho phép thanh toán hoặc hủy; đơn `Paid` có thể giao nhưng không thể thanh toán lần nữa. | Trung bình | Thường | Mỗi trạng thái gom hành vi và bước chuyển hợp lệ, thay cho các switch lặp trong nhiều method. | Tạo nhiều class trạng thái; nếu quy tắc chuyển bước rải rác, vòng đời có thể không nhất quán. |
| [Strategy](src/tqt97/Strategy/README.md) | Định nghĩa một họ thuật toán, đóng gói riêng từng thuật toán và làm chúng có thể thay thế cho nhau; cho phép thuật toán thay đổi độc lập với các client sử dụng nó. | Checkout dùng `StandardShipping` hoặc `ExpressShipping` để tính phí theo lựa chọn giao hàng. | Dễ | Rất thường | Có thể thay thuật toán độc lập; phần sử dụng chỉ cần biết contract chung. | Không cần pattern nếu chỉ có một thuật toán ổn định; cần chọn implementation tại nơi khởi tạo ứng dụng thay vì rải quyết định khắp codebase. |
| [Template Method](src/tqt97/TemplateMethod/README.md) | Định nghĩa bộ khung của một thuật toán trong một thao tác (operation) và trì hoãn một số bước cho lớp con; lớp con có thể định nghĩa lại các bước đó mà không thay đổi cấu trúc thuật toán. | Importer giữ khung đọc → kiểm tra → lưu; lớp nhập CSV/XML định nghĩa lại bước phân tích dữ liệu. | Trung bình | Thường (framework) | Giữ một quy trình nhất quán và tránh sao chép toàn bộ các bước. | Khóa cấu trúc vào kế thừa; override/hook quá nhiều khiến thứ tự thực thi khó dự đoán. |
| [Visitor](src/tqt97/Visitor/README.md) | Biểu diễn một thao tác (operation) sẽ thực hiện trên các phần tử (element) của một cấu trúc object; cho phép định nghĩa thao tác mới mà không thay đổi class của các phần tử đó. | Cây cú pháp (AST) giữ các node ổn định; visitor mới sinh SQL hoặc tính metrics mà không sửa class node. | Khó | Ít gặp | Gom một operation theo loại element, không rải `instanceof` khắp codebase. | Thêm loại element mới buộc cập nhật mọi visitor; không phù hợp khi cấu trúc element thay đổi liên tục. |

### Chọn nhanh khi phân vân giữa các pattern

| Nếu bài toán của bạn là… | Cân nhắc |
| --- | --- |
| API của thư viện/dịch vụ ngoài khác giao diện mà phần còn lại của ứng dụng đang dùng | **Adapter** chuyển đổi API tại biên tích hợp. |
| Một thao tác nghiệp vụ phải gọi nhiều subsystem theo trình tự và phần gọi không nên lặp lại trình tự đó | **Facade** cung cấp một điểm vào cấp cao cho các thao tác liên quan. |
| Kiểm soát lời gọi tới một object thật | **Proxy** kiểm tra quyền, cache hoặc trì hoãn truy cập; **Decorator** bọc object để thêm hành vi. |
| Thay cách thực hiện cùng một nghiệp vụ | **Strategy** chọn thuật toán; **State** đổi hành vi theo trạng thái hiện tại; **Template Method** giữ thứ tự các bước nhưng cho lớp con thay một số bước. |
| Tạo object với nhiều biến thể | **Factory Method** để lớp con chọn một loại sản phẩm; **Abstract Factory** tạo một bộ sản phẩm tương thích; **Builder** dựng object qua nhiều bước có kiểm tra. |
| Nhiều object cần phối hợp hoặc nhận thông báo | **Observer** phát thông báo tới subscriber; **Mediator** điều phối tương tác giữa các component; **Chain of Responsibility** chuyển request qua các handler theo thứ tự. |
| Thêm thao tác lên cấu trúc object ổn định | **Visitor** gom operation theo loại element; nếu cần xử lý cây theo cùng interface, cân nhắc **Composite**. |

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
