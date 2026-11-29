# 🔄 Visitor

> **Nhóm GoF:** Behavioral · **GoF Intent:** Biểu diễn operation thực hiện trên các element của object structure, để định nghĩa operation mới mà không đổi class của các element đó.

## 🧠 Bài toán và mô hình tư duy

**Mô hình tư duy:** Element có accept; ConcreteElement dispatch visitor theo kiểu cụ thể; Visitor định nghĩa operation cho từng loại element.

### Trước khi dùng pattern

Cách trực tiếp là thêm `instanceof`/switch theo từng element ở mọi báo cáo, làm logic phân tán. Visitor gom một operation theo loại element; thêm element mới sẽ yêu cầu cập nhật visitor.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Element` | Khai báo `accept(Visitor)` để nhận một visitor. |
| `ConcreteElement` | Gọi operation visitor tương ứng với kiểu cụ thể của element. |
| `Visitor` | Khai báo operation cho từng loại `ConcreteElement`. |
| `ConcreteVisitor` | Hiện thực một operation xuyên suốt các loại element. |
| `accept` + `visitConcreteElement` | Tạo double dispatch để chọn operation theo cả visitor và element type. |

```mermaid
flowchart LR
    Client["Client"] --> Element["Element.accept(visitor)"]
    Element --> Visitor["Visitor.visitConcrete(this)"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

Client gọi accept → element gọi visitConcrete(this) → visitor xử lý kiểu cụ thể và có thể đi tiếp children.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

AST node có visitor cho các phép export SQL và tính metrics; thêm phép toán mới tạo visitor mới, còn thêm node type cần cập nhật visitor.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Cấu trúc element tương đối ổn định nhưng thường xuyên cần thêm operation như phân tích, export hoặc báo cáo. | Chỉ có ít element và một vài operation đơn giản; polymorphism hoặc `match` dễ đọc hơn. |
| Muốn gom một operation xuyên suốt nhiều loại element thay vì rải `instanceof`/switch ở nhiều nơi. | Element type thay đổi thường xuyên vì mỗi loại mới buộc cập nhật interface và mọi visitor. |
| Có thể chấp nhận public dispatch/visitor API để thêm operation mà không sửa element. | Encapsulation yêu cầu element giấu cấu trúc hoặc operation cần thay đổi dữ liệu nội bộ mà không có API phù hợp. |



### Mapping theo mã nguồn

Conceptual: `Component.accept()` dispatch tới `Visitor` tương ứng; visitor cài operation cho từng concrete element. Practical: `Company`, `Department`, `Employee` tạo cấu trúc; `SalaryReport` duyệt để tổng hợp báo cáo.

## Quyết định và đánh đổi

Visitor có lợi khi cấu trúc element ổn định nhưng số operation tăng. Thêm element mới buộc cập nhật mọi visitor, nên không phù hợp khi schema đổi liên tục. Cân nhắc visitor cho AST/compiler; với vài kiểu và operation đơn giản, polymorphism hoặc match có thể ít ceremony hơn.

## 🔍 So sánh với pattern gần

| Cách tiếp cận | Mục tiêu | Chọn khi |
| --- | --- | --- |
| Visitor | Thêm operation mới trên một tập element ổn định qua double dispatch. | Số loại element ít đổi hơn số phép phân tích/xuất. |
| Polymorphism | Để mỗi element tự thực hiện hành vi của nó. | Hành vi gắn tự nhiên với một element và cần giữ encapsulation. |
| Interpreter | Mô hình hóa grammar và diễn giải biểu thức/ngôn ngữ nhỏ. | Bài toán là định nghĩa semantics cho grammar; Visitor có thể là cách thêm operation lên AST đó. |

## 💡 Mẹo áp dụng trong PHP

Dùng khi element ổn định, operation tăng; cập nhật visitor khi thêm element.


## ✅ Tự kiểm tra

1. Các loại element có ổn định hơn số operation cần thêm không?
2. Khi thêm ConcreteElement mới, có thể cập nhật tất cả visitor liên quan không?
3. Double dispatch có cần thiết, hay polymorphism/match đơn giản dễ bảo trì hơn?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 331 (Visitor Intent).
- [Refactoring.Guru — Visitor](https://refactoring.guru/design-patterns/visitor).
