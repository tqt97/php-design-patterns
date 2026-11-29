# 🔄 Template Method

> **Nhóm GoF:** Behavioral · **GoF Intent:** Định nghĩa bộ khung thuật toán trong một operation, trì hoãn một số bước cho lớp con định nghĩa lại mà không đổi cấu trúc thuật toán.

## 🧠 Bài toán và mô hình tư duy

**Mô hình tư duy:** AbstractClass giữ skeleton và gọi primitive/hook; ConcreteClass override các bước thay đổi, giữ thứ tự tổng thể.

### Trước khi dùng pattern

Cách trực tiếp là sao chép toàn workflow cho từng loại importer, khiến sửa thứ tự bước phải sửa nhiều bản. Template Method giữ skeleton một lần và cho subclass thay bước có chủ đích.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `AbstractClass` | Định nghĩa template method và giữ thứ tự tổng thể của thuật toán. |
| Primitive operation | Điểm mở rộng bắt buộc mà concrete class phải cung cấp. |
| Hook | Điểm mở rộng tùy chọn với hành vi mặc định. |
| `ConcreteClass` | Override các bước được phép thay đổi, không thay cấu trúc thuật toán. |

```mermaid
flowchart LR
    Client["Client"] --> Template["Template method"]
    Template --> Steps["Subclass steps / hooks"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

Client gọi template method → base class điều khiển trình tự → subclass thực hiện bước biến thể.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Base importer cố định bước đọc → validate → persist; CSV và XML subclass cung cấp parser riêng, không được đổi thứ tự validation và lưu.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Nhiều workflow lặp cùng thứ tự bước nhưng một vài bước thay đổi theo loại. | Chỉ có một workflow hoặc khác biệt nhỏ, ổn định; một hàm thường rõ hơn framework kế thừa. |
| Muốn bảo đảm thứ tự chung như đọc → validate → lưu, đồng thời cho phép subclass thay parser/khâu xử lý. | Các bước cần hoán đổi độc lập lúc chạy hoặc tổ hợp biến thể tăng; composition/Strategy linh hoạt hơn. |
| Có thể xác định rõ bước bắt buộc và hook tùy chọn. | Subclass phải override nhiều hook, phá invariant, hoặc base class khó thay đổi mà không ảnh hưởng hàng loạt lớp con. |



### Mapping theo mã nguồn

Conceptual: `AbstractClass` cố định skeleton; `ConcreteClass1/2` triển khai primitive operation/hook. Practical: `SocialNetwork` định nghĩa workflow; các lớp Facebook/Twitter thay bước đặc thù, phần gọi dịch vụ chỉ mô phỏng.

## Quyết định và đánh đổi

Dùng khi thứ tự quy trình phải ổn định nhưng một vài bước thay đổi theo loại. Nếu các bước cần hoán đổi runtime hoặc nhiều tổ hợp, Strategy/composition linh hoạt hơn. Tránh hook quá nhiều và không gọi phương thức có thể override trong constructor; phân biệt hook tùy chọn với bước bắt buộc.

## 🔍 So sánh với pattern gần

| Pattern | Cách tạo biến thể | Chọn khi |
| --- | --- | --- |
| Template Method | Kế thừa; subclass thay các bước trong skeleton cố định. | Thứ tự workflow phải giữ nguyên và biến thể thuộc về một vài bước. |
| Strategy | Composition; thay object thuật toán qua cùng contract. | Cần chọn hoặc đổi toàn bộ thuật toán, kể cả lúc chạy. |
| Factory Method | Override một bước tạo product trong workflow của Creator. | Điểm thay đổi chủ yếu là loại object được khởi tạo. |

## 💡 Mẹo áp dụng trong PHP

Giữ skeleton nhỏ, tránh override từ constructor, ghi rõ hook bắt buộc/tùy chọn.


## ✅ Tự kiểm tra

1. Thứ tự bước nào phải cố định và bước nào được phép override?
2. Bước nào bắt buộc phải hiện thực, bước nào chỉ là hook tùy chọn?
3. Cần kế thừa cố định một workflow, hay phải thay/hoán đổi thuật toán lúc chạy (trường hợp đó cân nhắc Strategy)?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 325 (Template Method Intent).
- [Refactoring.Guru — TemplateMethod](https://refactoring.guru/design-patterns/template-method).
