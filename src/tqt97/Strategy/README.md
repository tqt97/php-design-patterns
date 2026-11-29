# 🔄 Strategy

> **Nhóm GoF:** Behavioral · **GoF Intent:** Định nghĩa một họ thuật toán, đóng gói riêng và làm chúng thay thế được cho nhau; cho phép thuật toán biến đổi độc lập với client sử dụng nó.

## 🧠 Bài toán và mô hình tư duy

**Mô hình tư duy:** Strategy là contract thuật toán; ConcreteStrategy triển khai biến thể; Context giữ dữ liệu chung và ủy quyền.

### Trước khi dùng pattern

Cách trực tiếp là nhiều nơi lặp `switch` để chọn thuật toán và tự chạy từng nhánh. Strategy gom phần thực thi theo contract; composition root chọn implementation, còn client dùng abstraction.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Strategy` | Định nghĩa contract chung cho một họ thuật toán. |
| `ConcreteStrategy` | Hiện thực một thuật toán có thể thay thế cho các strategy khác. |
| `Context` | Giữ dữ liệu cần thiết và ủy quyền thuật toán qua `Strategy`. |
| Client/composition root | Chọn strategy; phần thực thi không rải switch chọn biến thể. |

```mermaid
flowchart LR
    Client["Client"] --> Context["Context"]
    Context --> Strategy["Strategy interface"]
    Strategy --> Concrete["ConcreteStrategy"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

Client/config chọn strategy → Context gọi qua interface → strategy trả kết quả.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Checkout nhận `ShippingStrategy`; `StandardShipping` và `ExpressShipping` tính phí theo cùng contract, còn chính sách chọn dựa trên lựa chọn giao hàng.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

> **Lưu ý:** Ví dụ thanh toán chỉ mô phỏng callback để minh họa cách thay Strategy. Nó không xác minh dữ liệu với cổng thanh toán và không được dùng để xử lý giao dịch thật.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Có nhiều thuật toán cùng mục đích/contract, và muốn thay chúng theo cấu hình hoặc lúc chạy. | Chỉ có một thuật toán ổn định, hoặc biến thể chỉ khác một dòng không có ý nghĩa riêng. |
| Nhiều client lặp switch để chọn cách tính; có thể gom quyết định tại một composition root. | Strategy class chỉ chuyển tiếp tới một hàm hoặc việc chọn vẫn bị lặp ở mọi nơi. |



### Mapping theo mã nguồn

Conceptual: `Context` giữ `Strategy` và ủy quyền thuật toán. Practical: `OrderController`/`PaymentFactory` chọn `PaymentMethod`; `CreditCardPayment` và `PayPalPayment` mô phỏng cách xử lý. Callback không xác minh giao dịch thật.

## Quyết định và đánh đổi

Strategy phù hợp khi có nhiều thuật toán thay thế cùng contract, và lựa chọn có thể cấu hình hoặc thay lúc chạy. Các nhánh chọn thuật toán lặp ở nhiều client là tín hiệu gom điểm lựa chọn; một nhánh nhỏ, ổn định chưa cần lớp riêng. Tách phần chọn strategy khỏi phần thực thi và xác định fallback khi không hỗ trợ.

## 🔍 So sánh với pattern gần

| Pattern | Nguồn gốc khác biệt | Chọn khi |
| --- | --- | --- |
| Strategy | Thuật toán được chọn bên ngoài context. | Cần hoán đổi cách thực hiện cùng một mục tiêu. |
| State | State nội bộ của object và transition lifecycle. | Hành vi object tự đổi theo state hiện tại. |
| Template Method | Một số bước lớp con override trong skeleton cố định. | Thứ tự thuật toán phải giữ nguyên và biến thể phù hợp với inheritance. |

## 💡 Mẹo áp dụng trong PHP

Inject strategy, đặt chọn lựa ở composition/config, quy định fallback và contract input/output.


## ✅ Tự kiểm tra

1. Các biến thể có cùng mục đích và có thể tuân theo cùng contract input/output không?
2. Thành phần nào chọn strategy, và lựa chọn có cần thay lúc chạy không?
3. Khác biệt có đủ lớn để đáng tạo strategy riêng; fallback khi không hỗ trợ là gì?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 315 (Strategy Intent).
- [Refactoring.Guru — Strategy](https://refactoring.guru/design-patterns/strategy).
