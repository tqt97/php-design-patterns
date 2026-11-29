# 🏗️ Prototype

> **Nhóm GoF:** Creational · **GoF Intent:** Chỉ định loại object cần tạo bằng một instance nguyên mẫu, rồi tạo object mới bằng cách sao chép nguyên mẫu đó.

**Nói đơn giản:** Nếu object mới gần giống một object đã cấu hình, hãy sao chép mẫu đó rồi thay các phần khác nhau thay vì dựng lại từ đầu.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Client chọn một prototype phù hợp, clone nó, rồi gán lại identity và dữ liệu riêng. Quy tắc clone phải nói rõ object con nào được sao chép và object nào được chia sẻ.

### Trước khi dùng pattern

Cách trực tiếp là dựng lại object phức tạp từ đầu hoặc sao chép thủ công từng field ở nhiều nơi. Prototype gom quy tắc clone, nhưng phải quyết định rõ shallow/deep copy.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Prototype` | Khai báo thao tác sao chép object mẫu. |
| `ConcretePrototype` | Sao chép dữ liệu và xử lý các quan hệ riêng của loại object đó. |
| Client | Chọn prototype, clone rồi thiết lập dữ liệu riêng của bản sao. |
| Bản sao | Có identity riêng; shallow/deep copy được quyết định theo ownership của dữ liệu. |

```mermaid
flowchart LR
    Client["Client"] --> Prototype["Prototype"]
    Prototype --> Clone["Cloned object"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client chọn prototype đã có cấu hình gần với object cần tạo.
2. Client clone prototype và đặt lại ID, liên kết hoặc state phải thuộc riêng về bản sao.
3. Client dùng object mới; thay đổi state riêng của bản sao không được vô tình làm đổi mẫu hoặc bản sao khác.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Hệ thống campaign clone một mẫu email đã có theme và layout, sau đó thay tiêu đề, người nhận và ID để tạo campaign mới.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Nhiều object mới gần giống object mẫu đã cấu hình, hoặc dựng lại từ đầu tốn kém/dễ sai. | Object khởi tạo đơn giản; constructor/factory thường rõ hơn clone. |
| Có quy tắc clone rõ cho identity, nested mutable object, back-reference và resource. | Object giữ socket/file/transaction hoặc shared mutable state mà không thể sao chép an toàn. |



### Mapping theo mã nguồn

Conceptual: `Prototype` khai báo clone; `ComponentWithBackReference` minh họa liên kết cần cập nhật sau clone. Practical: `Page` clone nội dung và cần gắn `Author` phù hợp; xem kỹ shallow/deep copy.

## Quyết định và đánh đổi

Dùng Prototype khi tạo object từ cấu hình mẫu rẻ hơn dựng lại hoặc số loại cấu hình mở rộng. `clone` mặc định trong PHP là shallow; object con vẫn có thể bị chia sẻ. Cài `__clone()` hoặc factory copy có chủ đích, rồi kiểm tra identity của các collaborator và back-reference.

## 🔍 So sánh với pattern gần

| Pattern | Cách tạo object | Chọn khi |
| --- | --- | --- |
| Prototype | Sao chép instance mẫu đã cấu hình. | Nhiều object mới gần giống nhau hoặc mẫu tốn công dựng. |
| Builder | Tạo Product qua các bước/representation. | Object cần quy trình dựng tường minh, không phải bản sao của instance đã có. |
| Factory Method | Lớp con chọn class product cần khởi tạo. | Cần quyết định loại concrete product trong workflow của Creator. |

## 💡 Mẹo áp dụng trong PHP

Trong PHP xử lý __clone, nested mutable object, ID và tài nguyên ownership.


## ✅ Tự kiểm tra

1. Tạo từ prototype có đơn giản/rẻ hơn dựng lại cấu hình này không?
2. Object con, ID, back-reference và resource nào phải được sao chép mới thay vì dùng chung?
3. Sau khi clone, invariant nào cần khôi phục trước khi object mới được đưa vào sử dụng?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 117 (Prototype Intent).
- [Refactoring.Guru — Prototype](https://refactoring.guru/design-patterns/prototype).
