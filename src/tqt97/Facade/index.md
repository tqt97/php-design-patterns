# Facade

> **Nhóm GoF:** Structural · **Ý định:** Cung cấp điểm gọi cấp cao cho một subsystem nhiều bước.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Facade cung cấp operation cấp cao; subsystem services giữ logic riêng; client chỉ cần biết facade cho use case phổ biến.

### Trước khi dùng pattern

Cách trực tiếp là để mọi client gọi subsystem theo đúng thứ tự và tự xử lý chi tiết từng bước. Facade cung cấp một use case cấp cao; client cần thao tác sâu vẫn có thể gọi subsystem.

## Cấu trúc và vai trò

- Facade cung cấp operation cấp cao
- subsystem services giữ logic riêng
- client chỉ cần biết facade cho use case phổ biến.

```mermaid
flowchart LR
    Client["Client"] --> Facade["Facade"]
    Facade --> Subsystem["Subsystem services"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gọi facade → facade điều phối subsystem theo thứ tự → tổng hợp kết quả hoặc lỗi.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

`CheckoutFacade` xác thực giỏ hàng, giữ tồn kho, tính phí, thu tiền và tạo đơn; từng subsystem vẫn có thể được dùng độc lập cho use case khác.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Checkout, khởi tạo SDK hoặc use case cần phối hợp nhiều service.

## Khi không nên dùng và đánh đổi

Facade trở thành God object hoặc API duy nhất cản trở use case cần kiểm soát chi tiết.



### Mapping theo mã nguồn

Conceptual: `Facade` gom chuỗi lời gọi tới `Subsystem1/2`, client không cần biết thứ tự nội bộ. Practical: `YouTubeDownloader` điều phối `YouTube` và `FFMpeg`/`FFMpegVideo`; các bước hiện chỉ là placeholder được in ra.

## Quyết định và đánh đổi

Dùng Facade để tạo entry point theo use case, không biến nó thành nơi chứa toàn bộ nghiệp vụ. Client vẫn có thể dùng subsystem trực tiếp nếu cần thao tác chuyên biệt. Facade cần phản ánh lỗi từng bước và trạng thái hoàn tất thật; output mô phỏng không được trình bày như tải/chuyển đổi thành công.

## So sánh với pattern gần

Adapter làm tương thích interface; Facade làm API subsystem dễ dùng; Mediator điều phối đồng nghiệp.

## Mẹo áp dụng trong PHP

Chia facade theo use case, để nghiệp vụ đúng domain/service, không nhồi toàn bộ logic.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Facade](https://refactoring.guru/design-patterns/facade).
