# State

> **Nhóm GoF:** Behavioral · **Ý định:** Ủy quyền hành vi cho state object hiện tại để hành vi thay đổi theo lifecycle.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Context giữ state; ConcreteState định nghĩa hành vi; transition thuộc state hoặc context theo thiết kế.

### Trước khi dùng pattern

Cách trực tiếp là nhiều method dùng chuỗi `if/switch` trên status và dễ cho phép transition không hợp lệ. State gom hành vi theo trạng thái, còn transition cần được mô hình hóa và kiểm soát.

## Cấu trúc và vai trò

- Context giữ state
- ConcreteState định nghĩa hành vi
- transition thuộc state hoặc context theo thiết kế.

```mermaid
flowchart LR
    Context["Context"] --> State["Current State"]
    State --> Next["Behavior / next State"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Event đến Context → State hiện tại xử lý → có thể chuyển state → hành vi sau thay đổi.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Order chuyển từ `Pending` sang `Paid` hoặc `Cancelled`; mỗi state quy định thao tác hợp lệ, ví dụ không thể thanh toán order đã hủy.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Order, ticket, kết nối hoặc thiết bị với chuyển trạng thái có quy tắc.

## Khi không nên dùng và đánh đổi

Chỉ vài nhánh/flag; số state × event phình to và khó thấy transition.



### Mapping theo mã nguồn

Conceptual: `Context` giữ `State`; state object xử lý hành vi và có thể chuyển sang state kế tiếp. Practical: `Order` ủy quyền cho `PendingPaymentState`, `PaidState`, `ShippedState` theo vòng đời đơn hàng.

## Quyết định và đánh đổi

Dùng State khi các thao tác hợp lệ thay đổi theo lifecycle và các nhánh điều kiện ngày càng khó kiểm soát. Lập bảng state × event trước khi code; nêu rõ transition, trạng thái cuối và event lặp. Nếu state được lưu DB, bảo vệ chuyển trạng thái bằng transaction/optimistic locking và kiểm tra quyền ở service layer.

## So sánh với pattern gần

Strategy thường do client chọn thuật toán; State phản ánh lifecycle và thường tự chuyển state.

## Mẹo áp dụng trong PHP

Liệt kê state/event/transition, xử lý idempotency, persistence và cạnh tranh cập nhật.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — State](https://refactoring.guru/design-patterns/state).
