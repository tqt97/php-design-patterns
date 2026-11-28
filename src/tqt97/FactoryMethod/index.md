# Factory Method

> **Nhóm GoF:** Creational · **Ý định:** Để subclass quyết định product cụ thể tại điểm tạo đã định nghĩa.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Creator định nghĩa factory method/workflow; ConcreteCreator chọn ConcreteProduct; client làm việc qua Product.

### Trước khi dùng pattern

Cách trực tiếp là Creator khởi tạo product cụ thể ngay trong workflow, khiến đổi product phải sửa lớp cha. Factory Method để lớp con chọn product trong khi giữ workflow chung.

## Cấu trúc và vai trò

- Creator định nghĩa factory method/workflow
- ConcreteCreator chọn ConcreteProduct
- client làm việc qua Product.

```mermaid
flowchart LR
    Client["Client"] --> Creator["Creator workflow"]
    Creator --> FactoryMethod["Factory method"]
    FactoryMethod --> Product["ConcreteProduct"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gọi workflow của Creator → factory method được override → workflow sử dụng product trừu tượng.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Framework định nghĩa vòng đời render chung; subclass của trang quyết định factory method trả `HTMLButton` hay `WindowsButton`.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Framework plugin, exporter/notifier nhiều loại nhưng dùng chung workflow.

## Khi không nên dùng và đánh đổi

Một lựa chọn đơn giản có thể inject từ composition root; subclass chỉ để gọi constructor.



### Mapping theo mã nguồn

Conceptual: `Creator` gọi factory method trong nghiệp vụ; `ConcreteCreator1/2` chọn `ConcreteProduct1/2`. Practical: `SocialNetworkPoster::post()` dùng `getSocialNetwork()`; `FacebookPoster` và `LinkedInPoster` tạo connector tương ứng. Các API là mô phỏng.

## Quyết định và đánh đổi

Factory Method phù hợp khi lớp cha sở hữu workflow nhưng lớp con quyết định product cụ thể. Nếu việc chọn loại nằm ở cấu hình/runtime bên ngoài và không cần kế thừa creator, factory object hoặc callable đơn giản hơn. Tránh tạo subclass chỉ để bọc một constructor duy nhất khi không có workflow chung cần mở rộng.

## So sánh với pattern gần

Abstract Factory tạo họ sản phẩm; Factory Method thường có một product; simple factory thường không phải GoF.

## Mẹo áp dụng trong PHP

Chỉ dùng kế thừa khi có điểm mở rộng thật; cân nhắc factory object/DI.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — FactoryMethod](https://refactoring.guru/design-patterns/factory-method).
