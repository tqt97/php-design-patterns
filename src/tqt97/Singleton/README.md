# 🏗️ Singleton

> **Nhóm GoF:** Creational · **GoF Intent:** Bảo đảm một class chỉ có một instance và cung cấp một điểm truy cập toàn cục tới instance đó.

**Nói đơn giản:** Một nơi quản lý instance duy nhất trong phạm vi đã định và cho các client lấy lại instance đó; đây không tự động bảo đảm duy nhất giữa nhiều process hay máy chủ.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Class kiểm soát việc tạo instance và cung cấp accessor dùng chung. Phạm vi duy nhất phải được nêu rõ (chẳng hạn process hoặc container), vì static không đồng nghĩa với toàn hệ thống.

### Trước khi dùng pattern

Cách trực tiếp thường là tạo instance ở nhiều nơi; Singleton ngăn điều đó trong một process scope nhưng đổi lại tạo global access và dependency ẩn. Container singleton thường giữ lợi ích lifecycle mà vẫn inject được.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Singleton` class | Quản lý instance duy nhất trong scope được định nghĩa. |
| Constructor/accessor | Hạn chế khởi tạo trực tiếp và cung cấp điểm truy cập dùng chung. |
| Client | Lấy instance qua global access; trong ứng dụng hiện đại thường thay bằng dependency injection. |

```mermaid
flowchart LR
    Client["Client"] --> Accessor["Singleton accessor"]
    Accessor --> Instance["Instance in defined scope"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client yêu cầu instance qua accessor thay vì tự gọi constructor.
2. Nếu scope chưa có instance, Singleton khởi tạo và lưu một instance.
3. Các lần yêu cầu tiếp theo trong đúng scope đó nhận lại instance đã lưu.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Trong một application container, cấu hình immutable được đăng ký một instance cho vòng đời container; mỗi request nhận dependency đã inject, không tự gọi static toàn cục.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Bất biến nghiệp vụ yêu cầu đúng một instance trong một scope cụ thể và có lý do rõ cho global access. | Chỉ muốn chia sẻ service/config/logger; DI container có thể quản lý một instance rồi inject. |
| Có thể định nghĩa chính xác scope/lifetime (process, request, container). | Cần phối hợp nhiều process/máy, hoặc static state gây test pollution/ẩn dependency. |



### Mapping theo mã nguồn

Conceptual: `Singleton` giữ instance trong phạm vi static của process và cung cấp accessor. Practical: `Logger`/`Config` minh họa truy cập dùng chung; đây là global access, khác singleton scope của DI container.

## Quyết định và đánh đổi

Chỉ dùng khi tính duy nhất là invariant thực sự và scope/lifecycle rõ. Static singleton làm dependency ẩn, test khó cô lập và không đồng bộ giữa process/worker; trong ứng dụng PHP chạy lâu, state còn có thể sống qua nhiều request. Ưu tiên container quản lý instance rồi inject dependency.

## 🔍 So sánh với pattern gần

| Cách tiếp cận | Số instance / phạm vi | Chọn khi |
| --- | --- | --- |
| GoF Singleton | Một instance và global access do class cung cấp. | Tính duy nhất/global access là yêu cầu thật. |
| DI container singleton | Một instance trong lifetime của container, được inject. | Muốn chia sẻ instance nhưng vẫn giữ dependency tường minh/testable. |
| Flyweight | Nhiều instance theo key, chia sẻ state chung. | Có nhiều object tương tự; không phải chỉ một instance toàn cục. |

## 💡 Mẹo áp dụng trong PHP

Ưu tiên inject dependency; PHP static không đảm bảo singleton toàn distributed system.


## ✅ Tự kiểm tra

1. Tính duy nhất cần áp dụng trong class, process, request, container hay toàn hệ thống phân tán?
2. Có cần global access thật sự, hay có thể inject một instance do container quản lý?
3. Static state có tồn tại qua nhiều request/worker và làm test hoặc reset khó không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 127 (Singleton Intent).
- [Refactoring.Guru — Singleton](https://refactoring.guru/design-patterns/singleton).
