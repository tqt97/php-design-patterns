# 🏗️ Factory Method

> **Nhóm GoF:** Creational · **GoF Intent:** Định nghĩa interface tạo object nhưng để lớp con quyết định class được khởi tạo, trì hoãn việc khởi tạo cho lớp con.

**Nói đơn giản:** Lớp cha giữ quy trình làm việc chung, nhưng dành một bước để lớp con chọn loại sản phẩm mà quy trình đó cần.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Workflow của `Creator` gọi một factory method; lớp con override bước đó để trả về `ConcreteProduct`. Workflow còn lại vẫn dùng `Product` chung.

### Trước khi dùng pattern

Cách trực tiếp là Creator khởi tạo product cụ thể ngay trong workflow, khiến đổi product phải sửa lớp cha. Factory Method để lớp con chọn product trong khi giữ workflow chung.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Product` | Interface sản phẩm mà workflow sử dụng. |
| `ConcreteProduct` | Lớp sản phẩm cụ thể được tạo. |
| `Creator` | Khai báo factory method và thường gọi method đó trong workflow chung. |
| `ConcreteCreator` | Override factory method để trả về `ConcreteProduct`. |
| Client | Dùng workflow/product abstraction, không chọn class concrete bên trong workflow. |

```mermaid
flowchart LR
    Client["Client"] --> Creator["Creator workflow"]
    Creator --> FactoryMethod["Factory method"]
    FactoryMethod --> Product["ConcreteProduct"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client gọi workflow chung được định nghĩa trong `Creator`.
2. Trong lúc chạy, workflow gọi factory method; lớp Creator cụ thể quyết định product nào được tạo.
3. Workflow tiếp tục dùng product qua interface chung nên không cần biết class cụ thể.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Framework định nghĩa vòng đời render chung; subclass của trang quyết định factory method trả `HTMLButton` hay `WindowsButton`.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Lớp cha sở hữu workflow ổn định nhưng cần lớp con cung cấp loại product mà workflow sử dụng. | Loại product được chọn từ cấu hình/runtime bên ngoài và có thể inject bằng factory object đơn giản. |
| Có điểm mở rộng kế thừa thực sự với nhiều Creator cụ thể. | Tạo subclass duy nhất chỉ để gọi constructor khác, không có workflow chung cần bảo toàn. |



### Mapping theo mã nguồn

Conceptual: `Creator` gọi factory method trong nghiệp vụ; `ConcreteCreator1/2` chọn `ConcreteProduct1/2`. Practical: `SocialNetworkPoster::post()` dùng `getSocialNetwork()`; `FacebookPoster` và `LinkedInPoster` tạo connector tương ứng. Các API là mô phỏng.

## Quyết định và đánh đổi

Factory Method phù hợp khi lớp cha sở hữu workflow nhưng lớp con quyết định product cụ thể. Nếu việc chọn loại nằm ở cấu hình/runtime bên ngoài và không cần kế thừa creator, factory object hoặc callable đơn giản hơn. Tránh tạo subclass chỉ để bọc một constructor duy nhất khi không có workflow chung cần mở rộng.

## 🔍 So sánh với pattern gần

| Pattern | Phạm vi tạo | Chọn khi |
| --- | --- | --- |
| Factory Method | Thường một product qua một điểm tạo trong workflow. | Subclass của Creator quyết định class product. |
| Abstract Factory | Một họ nhiều product tương thích. | Client cần tạo các product đi cùng một biến thể. |
| Simple Factory | Một điểm chọn product, thường không có Creator hierarchy. | Cần lựa chọn đơn giản ở composition root, không cần kế thừa workflow. |

## 💡 Mẹo áp dụng trong PHP

Chỉ dùng kế thừa khi có điểm mở rộng thật; cân nhắc factory object/DI.


## ✅ Tự kiểm tra

1. Có workflow chung do `Creator` sở hữu và một điểm tạo nào lớp con cần quyết định không?
2. Có một product qua interface, hay cần tạo nhiều product liên quan (trường hợp đó cân nhắc Abstract Factory)?
3. Lựa chọn product thực sự thuộc subclass, hay nên được inject từ cấu hình/composition root?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 107 (Factory Method Intent).
- [Refactoring.Guru — FactoryMethod](https://refactoring.guru/design-patterns/factory-method).
