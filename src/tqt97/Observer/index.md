# Observer

> **Nhóm GoF:** Behavioral · **Ý định:** Publisher thông báo subscriber khi có event mà không gọi chúng trực tiếp.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Publisher quản lý subscriptions; Observer định nghĩa notification; concrete observers phản ứng độc lập.

### Trước khi dùng pattern

Cách trực tiếp là repository gọi cứng logger, email và từng consumer sau mỗi thay đổi. Observer tách subscriber khỏi nguồn, nhưng cần quy định thứ tự, lỗi và vòng đời đăng ký.

## Cấu trúc và vai trò

- Publisher quản lý subscriptions
- Observer định nghĩa notification
- concrete observers phản ứng độc lập.

```mermaid
flowchart LR
    Publisher["Publisher / Subject"] --> Notify["notify()"]
    Notify --> Observer["Observers"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Observer đăng ký → publisher phát event → notify subscribers → mỗi observer xử lý hoặc enqueue.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Khi order được xác nhận, publisher phát `OrderConfirmed`; inventory cập nhật tồn kho và notification gửi email qua các subscriber riêng.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

UI update, cache invalidation hoặc nhiều phản ứng sau domain change.

## Khi không nên dùng và đánh đổi

Cần thứ tự/transaction nghiêm ngặt nhưng cơ chế event không cam kết điều đó.



### Mapping theo mã nguồn

Conceptual: `Subject` quản lý subscription/thông báo; `ConcreteObserverA/B` phản ứng khi state/event đổi. Practical: `UserRepository` phát event qua `SplSubject`; `Logger` và `OnboardingNotification` là observer.

## Quyết định và đánh đổi

Dùng Observer khi nguồn không nên biết danh sách consumer. Tránh phụ thuộc thứ tự ngầm hoặc subscriber có side effect khó dự đoán; xác định unsubscribe và xử lý exception. Nếu sự kiện phải bền vững hoặc giao dịch nhất quán với database, in-process observer không thay thế transactional outbox/message broker.

## So sánh với pattern gần

Observer in-process thường đồng bộ; broker thêm persistence/delivery/retry; Mediator điều phối.

## Mẹo áp dụng trong PHP

Quản lý unsubscribe, lỗi subscriber, vòng lặp; dùng outbox khi cần bền vững.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Observer](https://refactoring.guru/design-patterns/observer).
