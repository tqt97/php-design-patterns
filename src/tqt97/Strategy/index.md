# Strategy

> **Nhóm GoF:** Behavioral · **Ý định:** Hoán đổi thuật toán cùng mục đích qua một hợp đồng chung.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Strategy là contract thuật toán; ConcreteStrategy triển khai biến thể; Context giữ dữ liệu chung và ủy quyền.

### Trước khi dùng pattern

Cách trực tiếp là nhiều nơi lặp `switch` để chọn thuật toán và tự chạy từng nhánh. Strategy gom phần thực thi theo contract; composition root chọn implementation, còn client dùng abstraction.

## Cấu trúc và vai trò

- Strategy là contract thuật toán
- ConcreteStrategy triển khai biến thể
- Context giữ dữ liệu chung và ủy quyền.

```mermaid
flowchart LR
    Client["Client"] --> Context["Context"]
    Context --> Strategy["Strategy interface"]
    Strategy --> Concrete["ConcreteStrategy"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client/config chọn strategy → Context gọi qua interface → strategy trả kết quả.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Checkout nhận `ShippingStrategy`; `StandardShipping` và `ExpressShipping` tính phí theo cùng contract, còn chính sách chọn dựa trên lựa chọn giao hàng.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

> **Lưu ý:** Ví dụ thanh toán chỉ mô phỏng callback để minh họa cách thay Strategy. Nó không xác minh dữ liệu với cổng thanh toán và không được dùng để xử lý giao dịch thật.

## Khi nên dùng

Pricing, tax, shipping, payment hoặc sorting nhiều biến thể.

## Khi không nên dùng và đánh đổi

Không cần tạo Strategy nếu chỉ có một thuật toán ổn định, hoặc các biến thể quá nhỏ để đáng có contract/lớp riêng. Nhiều nhánh chọn thuật toán bị lặp trong các client thường là dấu hiệu để gom lựa chọn vào một composition root và ủy quyền phần thực thi cho Strategy.



### Mapping theo mã nguồn

Conceptual: `Context` giữ `Strategy` và ủy quyền thuật toán. Practical: `OrderController`/`PaymentFactory` chọn `PaymentMethod`; `CreditCardPayment` và `PayPalPayment` mô phỏng cách xử lý. Callback không xác minh giao dịch thật.

## Quyết định và đánh đổi

Strategy phù hợp khi có nhiều thuật toán thay thế cùng contract, và lựa chọn có thể cấu hình hoặc thay lúc chạy. Các nhánh chọn thuật toán lặp ở nhiều client là tín hiệu gom điểm lựa chọn; một nhánh nhỏ, ổn định chưa cần lớp riêng. Tách phần chọn strategy khỏi phần thực thi và xác định fallback khi không hỗ trợ.

## So sánh với pattern gần

State là lifecycle và có chuyển trạng thái; Template Method dùng kế thừa thay cho composition.

## Mẹo áp dụng trong PHP

Inject strategy, đặt chọn lựa ở composition/config, quy định fallback và contract input/output.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Strategy](https://refactoring.guru/design-patterns/strategy).
