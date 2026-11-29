# 🧩 Bridge

> **Nhóm GoF:** Structural · **GoF Intent:** Tách abstraction khỏi implementation để hai phần có thể biến đổi độc lập.

## 🧠 Bài toán và mô hình tư duy

**Mô hình tư duy:** Abstraction giữ Implementor; RefinedAbstraction mở rộng khái niệm; ConcreteImplementor hiện thực cơ chế độc lập.

### Trước khi dùng pattern

Cách trực tiếp là tạo subclass cho từng tổ hợp loại trang và renderer; số lớp tăng theo tích hai chiều biến thể. Bridge thay kế thừa chéo bằng hai hierarchy nối qua composition.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Abstraction` | Định nghĩa API client dùng và giữ tham chiếu tới `Implementor`. |
| `RefinedAbstraction` | Mở rộng abstraction mà không đổi cơ chế thực hiện. |
| `Implementor` | Khai báo các thao tác cơ chế độc lập với abstraction. |
| `ConcreteImplementor` | Cung cấp từng cách thực hiện cụ thể. |
| Client | Chọn/nhận abstraction đã được ghép với implementation phù hợp. |

```mermaid
flowchart LR
    Client["Client"] --> Abstraction["Abstraction"]
    Abstraction --> Implementor["Implementor"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

Client gọi abstraction → abstraction ủy quyền implementor → hai chiều biến thể phối hợp qua composition.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

`RemoteControl` gửi lệnh qua `Device` interface; cùng một remote có thể điều khiển `TV` hoặc `Radio`, và loại remote nâng cao vẫn mở rộng độc lập.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Có hai chiều thay đổi độc lập, như loại trang và định dạng render; ghép mọi tổ hợp bằng kế thừa sẽ tạo nhiều subclass. | Chỉ có một chiều biến thể hoặc hai nhánh luôn thay đổi cùng nhau; composition injection đơn giản có thể đủ. |
| Abstraction cần giữ ý nghĩa phía client, còn Implementor thay đổi cơ chế bên dưới. | Hai interface chỉ được nối với nhau nhưng không có kế hoạch biến đổi độc lập; Bridge lúc này chỉ thêm indirection. |



### Mapping theo mã nguồn

Conceptual: `Abstraction` giữ `Implementation`; `ExtendedAbstraction` mở rộng thao tác; `ConcreteImplementationA/B` cung cấp hai cơ chế. Practical: `Page` ghép với `Renderer`; `SimplePage`/`ProductPage` có thể render qua `HTMLRenderer` hoặc `JsonRenderer`.

## Quyết định và đánh đổi

Bridge có giá trị khi hai trục thay đổi độc lập và tổ hợp của chúng sẽ tạo nhiều subclass. Nếu chỉ một trục biến đổi, constructor injection đơn giản hơn. Ranh giới cần rõ: abstraction giữ ý nghĩa nghiệp vụ, implementor giữ cơ chế; nếu abstraction chỉ chuyển tiếp mọi lời gọi thì việc tách có thể chưa đem lại lợi ích.

## 🔍 So sánh với pattern gần

| Pattern | Chọn khi |
| --- | --- |
| Adapter | Có class/interface hiện hữu không tương thích và cần chuyển đổi tại biên. |
| Bridge | Thiết kế từ đầu hai hierarchy có thể thay đổi độc lập và cần ghép bằng composition. |
| Abstract Factory | Cần tạo một họ product tương thích; không nhất thiết tách hai chiều abstraction/implementation. |

## 💡 Mẹo áp dụng trong PHP

Dùng composition, đặt tên rõ hai chiều, không biến Implementor thành service locator.


## ✅ Tự kiểm tra

1. Abstraction và implementation có thể thay đổi độc lập trong yêu cầu hiện tại không?
2. Abstraction có giữ ý nghĩa phía client, còn Implementor giữ cơ chế bên dưới không?
3. Số tổ hợp subclass cần tránh có đủ lớn để bù chi phí thêm một abstraction không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 151 (Bridge Intent).
- [Refactoring.Guru — Bridge](https://refactoring.guru/design-patterns/bridge).
