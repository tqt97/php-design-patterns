# Singleton

> **Nhóm GoF:** Creational · **Ý định:** Giới hạn một instance trong một scope/lifetime được xác định.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Singleton quản lý instance và accessor trong một scope; consumer dùng nó thay constructor trực tiếp.

### Trước khi dùng pattern

Cách trực tiếp thường là tạo instance ở nhiều nơi; Singleton ngăn điều đó trong một process scope nhưng đổi lại tạo global access và dependency ẩn. Container singleton thường giữ lợi ích lifecycle mà vẫn inject được.

## Cấu trúc và vai trò

- Singleton quản lý instance và accessor trong một scope
- consumer dùng nó thay constructor trực tiếp.

```mermaid
flowchart LR
    Client["Client"] --> Accessor["Singleton accessor"]
    Accessor --> Instance["Instance in defined scope"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Lần gọi đầu khởi tạo/đặt instance → các lần sau trong cùng scope nhận lại instance.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Trong một application container, cấu hình immutable được đăng ký một instance cho vòng đời container; mỗi request nhận dependency đã inject, không tự gọi static toàn cục.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Tài nguyên thực sự duy nhất trong process với lifecycle rõ ràng.

## Khi không nên dùng và đánh đổi

Service/config/logger thông thường; cần test isolation; hệ thống nhiều process/máy.



### Mapping theo mã nguồn

Conceptual: `Singleton` giữ instance trong phạm vi static của process và cung cấp accessor. Practical: `Logger`/`Config` minh họa truy cập dùng chung; đây là global access, khác singleton scope của DI container.

## Quyết định và đánh đổi

Chỉ dùng khi tính duy nhất là invariant thực sự và scope/lifecycle rõ. Static singleton làm dependency ẩn, test khó cô lập và không đồng bộ giữa process/worker; trong ứng dụng PHP chạy lâu, state còn có thể sống qua nhiều request. Ưu tiên container quản lý instance rồi inject dependency.

## So sánh với pattern gần

Flyweight có nhiều instance chia sẻ theo key; DI container singleton chỉ trong scope container.

## Mẹo áp dụng trong PHP

Ưu tiên inject dependency; PHP static không đảm bảo singleton toàn distributed system.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Singleton](https://refactoring.guru/design-patterns/singleton).
