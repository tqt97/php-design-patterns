# Mediator

> **Nhóm GoF:** Behavioral · **Ý định:** Gom quy tắc tương tác của nhiều đồng nghiệp vào một coordinator.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Mediator điều phối colleagues; ConcreteMediator biết quy tắc tương tác; colleagues gửi sự kiện thay vì phụ thuộc chéo.

### Trước khi dùng pattern

Cách trực tiếp là component gọi trực tiếp mọi component liên quan, tạo phụ thuộc nhiều-nhiều. Mediator nhận thông báo và điều phối tương tác; cần tránh để nó thành nơi chứa toàn bộ logic.

## Cấu trúc và vai trò

- Mediator điều phối colleagues
- ConcreteMediator biết quy tắc tương tác
- colleagues gửi sự kiện thay vì phụ thuộc chéo.

```mermaid
flowchart LR
    ColleagueA["Colleague A"] --> Mediator["Mediator"]
    Mediator --> ColleagueB["Colleague B / peers"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Colleague báo mediator → mediator quyết định thành phần phản ứng → colleague cập nhật theo điều phối.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Trong form đặt chuyến bay, đổi ngày cập nhật giá và kiểm tra chỗ; field báo mediator, mediator điều phối component liên quan thay vì field gọi lẫn nhau.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Form nhiều trường, dialog, workflow hay chat room.

## Khi không nên dùng và đánh đổi

Hai object giao tiếp đơn giản; mediator bắt đầu ôm mọi nghiệp vụ thành God object.



### Mapping theo mã nguồn

Conceptual: `ConcreteMediator` giữ tham chiếu các component và điều phối tương tác; `BaseComponent` gửi thông báo qua mediator. Practical: `EventDispatcher` tách `UserRepository` khỏi `Logger` và `OnboardingNotification`; đây là biến thể event-dispatcher, không phải mediator UI thuần.

## Quyết định và đánh đổi

Dùng Mediator khi quan hệ nhiều-nhiều khiến component phụ thuộc chéo. Nếu mediator biết mọi chi tiết và chứa mọi rule, nó thành God Object; chia theo use case hoặc domain event. Event async cần xác định thứ tự, lỗi subscriber, retry và tính nhất quán; event đồng bộ trong ví dụ không bảo đảm các thuộc tính đó.

## So sánh với pattern gần

Observer phát thông báo một-nhiều; Mediator quyết định điều phối tương tác giữa colleagues.

## Mẹo áp dụng trong PHP

Chia mediator theo feature/use case; giữ domain logic ngoài coordinator.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Mediator](https://refactoring.guru/design-patterns/mediator).
