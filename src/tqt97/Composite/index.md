# Composite

> **Nhóm GoF:** Structural · **Ý định:** Dùng cùng abstraction để thao tác node đơn và nhóm trong cây.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Component khai báo thao tác; Leaf xử lý node cuối; Composite chứa Component con và tổng hợp thao tác đệ quy.

### Trước khi dùng pattern

Cách trực tiếp là client tự kiểm tra từng node là leaf hay nhóm rồi đệ quy qua children. Composite đặt thao tác đệ quy vào node nhóm và cho client gọi cùng contract.

## Cấu trúc và vai trò

- Component khai báo thao tác
- Leaf xử lý node cuối
- Composite chứa Component con và tổng hợp thao tác đệ quy.

```mermaid
flowchart LR
    Client["Client"] --> Component["Component"]
    Component --> Leaf["Leaf"]
    Component --> Composite["Composite → children"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gọi cùng một contract → Leaf xử lý trực tiếp hoặc Composite chuyển tiếp xuống children.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

`Directory` và `File` cùng hiện thực `Node`; gọi `size()` trên directory cộng kích thước cây con, còn file trả kích thước riêng.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Thư mục, menu, cây UI, biểu thức hoặc nhóm quyền phân cấp.

## Khi không nên dùng và đánh đổi

Leaf và container có hành vi khác hẳn; interface ép leaf có thao tác children vô nghĩa.



### Mapping theo mã nguồn

Conceptual: `Component` thống nhất thao tác; `Leaf` xử lý đơn; `Composite` quản lý children và chuyển tiếp. Practical: `FormElement` là contract; `Input` là leaf; `FieldComposite`/`Fieldset` gom phần tử; `Form` là client của cây.

## Quyết định và đánh đổi

Dùng Composite khi cấu trúc đệ quy và client cần xử lý node đơn/nhóm qua cùng thao tác. Quyết định quan trọng là contract chung có bao gồm thao tác quản lý con hay chỉ operation nghiệp vụ; API “transparent” dễ dùng nhưng có thể tạo phương thức vô nghĩa ở leaf. Xác định kiểu dữ liệu kết quả của leaf và composite nhất quán.

## So sánh với pattern gần

Decorator bọc một component để thêm hành vi; Composite quản lý nhiều con và cấu trúc cây.

## Mẹo áp dụng trong PHP

Chặn chu kỳ/self-child, xác định thứ tự duyệt và hành vi với node rỗng.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Composite](https://refactoring.guru/design-patterns/composite).
