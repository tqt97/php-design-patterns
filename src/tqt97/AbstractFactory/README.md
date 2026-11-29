# 🏗️ Abstract Factory

> **Nhóm GoF:** Creational · **GoF Intent:** Cung cấp interface để tạo các họ object có liên quan hoặc phụ thuộc nhau mà không chỉ định class cụ thể.

**Nói đơn giản:** Chọn một bộ sản phẩm (ví dụ giao diện Windows hoặc macOS), rồi bảo đảm mọi thành phần được tạo ra đều thuộc cùng bộ.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** `AbstractFactory` khai báo cách tạo từng loại sản phẩm; `ConcreteFactory` tạo trọn một họ tương thích; client chỉ gọi các interface chung.

### Trước khi dùng pattern

Cách trực tiếp là để client tự gọi constructor của từng widget, dễ trộn Button của Windows với Dialog của macOS. Factory gom quyết định theo họ và bảo đảm client chỉ nhận các contract tương thích.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `AbstractFactory` | Khai báo phép tạo cho từng loại `AbstractProduct`. |
| `ConcreteFactory` | Tạo một bộ `ConcreteProduct` cùng họ. |
| `AbstractProduct` | Định nghĩa contract chung cho từng loại sản phẩm. |
| `ConcreteProduct` | Hiện thực sản phẩm cụ thể trong một họ. |
| `Client` | Dùng abstraction và chọn một factory để tránh trộn các họ. |

```mermaid
flowchart LR
    Client["Client"] --> Factory["AbstractFactory"]
    Factory --> Products["Products cùng họ"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client chọn factory ứng với biến thể cần dùng (ví dụ Windows).
2. Factory đó tạo từng loại sản phẩm qua các interface chung.
3. Client phối hợp các sản phẩm cùng họ mà không ghép nhầm sản phẩm của biến thể khác.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Ví dụ UI đa nền tảng: `WindowsFactory` tạo `WindowsButton` và `WindowsDialog`, còn `MacFactory` tạo bộ tương ứng; màn hình chỉ nhận `Button`/`Dialog` abstraction.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Có nhiều họ sản phẩm; các loại product trong cùng họ phải tương thích và được chọn cùng một biến thể. | Chỉ có một product cần thay thế, hoặc các product độc lập nhau. Khi đó factory đơn giản/Factory Method có thể đủ. |
| Client cần tạo cả bộ sản phẩm nhưng không nên phụ thuộc class cụ thể. | Họ sản phẩm ổn định, không có biến thể thực tế; tạo interface và factory cho mọi loại chỉ tăng boilerplate. |



### Mapping theo mã nguồn

Conceptual: `AbstractFactory` khai báo `createProductA/B`; `ConcreteFactory1/2` tạo các cặp sản phẩm; client chỉ biết `AbstractProductA/B`. Practical: `TemplateFactory` tạo `TitleTemplate` và `PageTemplate`; các template page giữ renderer tương ứng.

## Quyết định và đánh đổi

Chọn mẫu này khi tính đúng đắn phụ thuộc vào việc các sản phẩm được tạo cùng một biến thể. Nếu chỉ có một product cần thay thế, Factory Method thường nhẹ hơn. Khi thêm loại product mới, mọi factory phải được cập nhật; hãy cân nhắc chi phí đó so với lợi ích ngăn trộn các họ sản phẩm.

## 🔍 So sánh với pattern gần

| Pattern | Chọn khi |
| --- | --- |
| Factory Method | Lớp con cần chọn một product trong workflow chung. |
| Abstract Factory | Client cần một bộ nhiều product tương thích và cần chọn cả họ cùng lúc. |
| Builder | Bài toán là dựng một product qua quy trình/bước, có thể tạo các representation khác nhau. |

## 💡 Mẹo áp dụng trong PHP

Chọn factory một lần ở composition root, truyền cùng instance để tránh trộn họ.


## ✅ Tự kiểm tra

1. Có ít nhất hai họ sản phẩm, và các sản phẩm trong mỗi họ có cần tương thích với nhau không?
2. Client có thể làm việc chỉ qua `AbstractProduct`, không tham chiếu lớp cụ thể không?
3. Khi thêm một loại product mới, có chấp nhận cập nhật mọi factory hay nên đổi cách tổ chức không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 87 (Abstract Factory Intent).
- [Refactoring.Guru — AbstractFactory](https://refactoring.guru/design-patterns/abstract-factory).
