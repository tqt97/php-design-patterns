# Visitor

> **Nhóm GoF:** Behavioral · **Ý định:** Thêm operation mới lên element types mà không đặt logic đó vào từng element.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Element có accept; ConcreteElement dispatch visitor theo kiểu cụ thể; Visitor định nghĩa operation cho từng loại element.

### Trước khi dùng pattern

Cách trực tiếp là thêm `instanceof`/switch theo từng element ở mọi báo cáo, làm logic phân tán. Visitor gom một operation theo loại element; thêm element mới sẽ yêu cầu cập nhật visitor.

## Cấu trúc và vai trò

- Element có accept
- ConcreteElement dispatch visitor theo kiểu cụ thể
- Visitor định nghĩa operation cho từng loại element.

```mermaid
flowchart LR
    Client["Client"] --> Element["Element.accept(visitor)"]
    Element --> Visitor["Visitor.visitConcrete(this)"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gọi accept → element gọi visitConcrete(this) → visitor xử lý kiểu cụ thể và có thể đi tiếp children.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

AST node có visitor cho các phép export SQL và tính metrics; thêm phép toán mới tạo visitor mới, còn thêm node type cần cập nhật visitor.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Nhiều phép phân tích/xuất trên AST hoặc cấu trúc element ổn định.

## Khi không nên dùng và đánh đổi

Thường xuyên thêm element type, cần encapsulation mạnh hoặc nhiều visitor khó đồng bộ.



### Mapping theo mã nguồn

Conceptual: `Component.accept()` dispatch tới `Visitor` tương ứng; visitor cài operation cho từng concrete element. Practical: `Company`, `Department`, `Employee` tạo cấu trúc; `SalaryReport` duyệt để tổng hợp báo cáo.

## Quyết định và đánh đổi

Visitor có lợi khi cấu trúc element ổn định nhưng số operation tăng. Thêm element mới buộc cập nhật mọi visitor, nên không phù hợp khi schema đổi liên tục. Cân nhắc visitor cho AST/compiler; với vài kiểu và operation đơn giản, polymorphism hoặc match có thể ít ceremony hơn.

## So sánh với pattern gần

Interpreter thực thi semantics AST; Visitor thêm operations; double dispatch chọn theo cả hai kiểu.

## Mẹo áp dụng trong PHP

Dùng khi element ổn định, operation tăng; cập nhật visitor khi thêm element.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Visitor](https://refactoring.guru/design-patterns/visitor).
