# Bridge

> **Nhóm GoF:** Structural · **Ý định:** Tách abstraction và cơ chế thực thi để hai chiều mở rộng độc lập.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Abstraction giữ Implementor; RefinedAbstraction mở rộng khái niệm; ConcreteImplementor hiện thực cơ chế độc lập.

### Trước khi dùng pattern

Cách trực tiếp là tạo subclass cho từng tổ hợp loại trang và renderer; số lớp tăng theo tích hai chiều biến thể. Bridge thay kế thừa chéo bằng hai hierarchy nối qua composition.

## Cấu trúc và vai trò

- Abstraction giữ Implementor
- RefinedAbstraction mở rộng khái niệm
- ConcreteImplementor hiện thực cơ chế độc lập.

```mermaid
flowchart LR
    Client["Client"] --> Abstraction["Abstraction"]
    Abstraction --> Implementor["Implementor"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gọi abstraction → abstraction ủy quyền implementor → hai chiều biến thể phối hợp qua composition.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

`RemoteControl` gửi lệnh qua `Device` interface; cùng một remote có thể điều khiển `TV` hoặc `Radio`, và loại remote nâng cao vẫn mở rộng độc lập.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Nhiều loại điều khiển × nhiều thiết bị, hoặc báo cáo × định dạng xuất.

## Khi không nên dùng và đánh đổi

Chỉ có một chiều biến thể; abstraction/implementor tách ra nhưng không thực sự thay đổi độc lập.



### Mapping theo mã nguồn

Conceptual: `Abstraction` giữ `Implementation`; `ExtendedAbstraction` mở rộng thao tác; `ConcreteImplementationA/B` cung cấp hai cơ chế. Practical: `Page` ghép với `Renderer`; `SimplePage`/`ProductPage` có thể render qua `HTMLRenderer` hoặc `JsonRenderer`.

## Quyết định và đánh đổi

Bridge có giá trị khi hai trục thay đổi độc lập và tổ hợp của chúng sẽ tạo nhiều subclass. Nếu chỉ một trục biến đổi, constructor injection đơn giản hơn. Ranh giới cần rõ: abstraction giữ ý nghĩa nghiệp vụ, implementor giữ cơ chế; nếu abstraction chỉ chuyển tiếp mọi lời gọi thì việc tách có thể chưa đem lại lợi ích.

## So sánh với pattern gần

Adapter xử lý bất tương thích đã có; Bridge chủ động thiết kế hai nhánh composition.

## Mẹo áp dụng trong PHP

Dùng composition, đặt tên rõ hai chiều, không biến Implementor thành service locator.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Bridge](https://refactoring.guru/design-patterns/bridge).
