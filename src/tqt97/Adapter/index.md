# Adapter

> **Nhóm GoF:** Structural · **Ý định:** Dịch interface của một thành phần sang hợp đồng client cần.

## Bài toán và mô hình tư duy

**Bài toán:** Client đã phụ thuộc vào một hợp đồng ổn định nhưng thư viện ngoài dùng tên hàm, kiểu dữ liệu hoặc semantics khác; sửa mọi nơi gọi sẽ lan thay đổi.

### Trước khi dùng pattern

Cách trực tiếp thường là thêm nhánh `if` ở mọi nơi gọi vendor API để đổi tên tham số, đơn vị và lỗi. Adapter gom phép đổi một lần tại biên, giữ client nói bằng Target contract.

## Cấu trúc và vai trò

- Target là hợp đồng mong muốn
- Adapter hiện thực Target và giữ Adaptee
- Adaptee là API không tương thích.

```mermaid
flowchart LR
    Client["Client"] --> Target["Target interface"]
    Target --> Adapter["Adapter"]
    Adapter --> Adaptee["Adaptee"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gọi Target → Adapter ánh xạ dữ liệu/lời gọi → Adaptee thực thi → Adapter trả kết quả theo Target.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Một thư viện cũ trả nhiệt độ Fahrenheit dưới dạng chuỗi, trong khi ứng dụng cần Celsius dạng số; adapter chuyển đơn vị, kiểu dữ liệu và lỗi parse tại biên.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Tích hợp SDK/legacy API, payment gateway hoặc thư viện ngoài không thể sửa.

## Khi không nên dùng và đánh đổi

Client vốn đã dùng được API gốc; mapping phức tạp đến mức đang che khác biệt nghiệp vụ.



### Mapping theo mã nguồn

Conceptual: `Target` là hợp đồng client, `Adaptee` là API có sẵn, `Adapter` chuyển lời gọi. Practical: `Notification` là Target; `EmailNotification` triển khai trực tiếp; `SlackNotification` bọc `SlackApi`, đổi title/message sang chat message. Email chỉ mô phỏng output.

## Quyết định và đánh đổi

Adapter phù hợp khi khác biệt nằm ở biên tích hợp và có thể ánh xạ ổn định. Nếu client cần biết quá nhiều chi tiết vendor hoặc chuyển đổi làm mất semantics, tạo application port riêng và chuẩn hóa lỗi/dữ liệu rõ ràng. Đừng dùng Adapter chỉ để đổi tên một phương thức nội bộ nếu không có ranh giới tương thích thực sự.

## So sánh với pattern gần

Decorator giữ interface để thêm trách nhiệm; Adapter đổi interface; Facade đơn giản hóa subsystem.

## Mẹo áp dụng trong PHP

Giữ vendor types ở biên, ánh xạ lỗi và đơn vị; contract-test adapter.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Adapter](https://refactoring.guru/design-patterns/adapter).
