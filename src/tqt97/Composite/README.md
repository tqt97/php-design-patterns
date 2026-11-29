# 🧩 Composite

> **Nhóm GoF:** Structural · **GoF Intent:** Ghép object thành cây biểu diễn quan hệ toàn thể–bộ phận, để client xử lý object đơn và nhóm object thống nhất.

**Nói đơn giản:** Nếu một mục có thể là “một món” hoặc “một nhóm chứa các món khác”, hãy cho cả hai cùng đáp ứng một thao tác như `render()` hoặc `total()`.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** `Leaf` thực hiện thao tác trực tiếp; `Composite` chứa các `Component` con và áp dụng thao tác xuống chúng. Client gọi cùng một interface ở mọi cấp của cây.

### Trước khi dùng pattern

Cách trực tiếp là client tự kiểm tra từng node là leaf hay nhóm rồi đệ quy qua children. Composite đặt thao tác đệ quy vào node nhóm và cho client gọi cùng contract.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Component` | Định nghĩa thao tác chung; API quản lý children tùy thiết kế. |
| `Leaf` | Node cuối, thực hiện thao tác mà không có children. |
| `Composite` | Giữ `Component` con và tổng hợp/ủy quyền thao tác đệ quy. |
| Client | Gọi qua `Component`, không tự duyệt cây hay phân nhánh theo loại node. |

```mermaid
flowchart LR
    Client["Client"] --> Component["Component"]
    Component --> Leaf["Leaf"]
    Component --> Composite["Composite → children"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client gọi cùng một thao tác trên một `Component`.
2. Nếu đó là `Leaf`, nó tự xử lý; nếu là `Composite`, nó áp dụng thao tác lên các component con.
3. Kết quả nhóm được tổng hợp khi lời gọi quay trở lại từ các nhánh con.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

`Directory` và `File` cùng hiện thực `Node`; gọi `size()` trên directory cộng kích thước cây con, còn file trả kích thước riêng.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Có cấu trúc part-whole đệ quy và cùng phép toán cần áp dụng cho node đơn lẫn nhóm. | Dữ liệu phẳng hoặc thao tác trên leaf và group hoàn toàn khác nhau. |
| Client thường tự phân nhánh `Leaf`/`Composite` rồi duyệt children. | Interface chung ép Leaf phải có thao tác children vô nghĩa hoặc làm type safety yếu đi. |



### Mapping theo mã nguồn

Conceptual: `Component` thống nhất thao tác; `Leaf` xử lý đơn; `Composite` quản lý children và chuyển tiếp. Practical: `FormElement` là contract; `Input` là leaf; `FieldComposite`/`Fieldset` gom phần tử; `Form` là client của cây.

## Quyết định và đánh đổi

Dùng Composite khi cấu trúc đệ quy và client cần xử lý node đơn/nhóm qua cùng thao tác. Quyết định quan trọng là contract chung có bao gồm thao tác quản lý con hay chỉ operation nghiệp vụ; API “transparent” dễ dùng nhưng có thể tạo phương thức vô nghĩa ở leaf. Xác định kiểu dữ liệu kết quả của leaf và composite nhất quán.

## 🔍 So sánh với pattern gần

| Pattern | Cấu trúc | Chọn khi |
| --- | --- | --- |
| Composite | Một node có thể chứa nhiều node con trong cây. | Cần thao tác thống nhất trên leaf và nhóm. |
| Decorator | Một object bọc một component cùng interface. | Cần thêm trách nhiệm cho object, không tạo part-whole tree. |
| Visitor | Một operation đi qua các loại node trong object structure. | Cần thêm operations trên cấu trúc tương đối ổn định. |

## 💡 Mẹo áp dụng trong PHP

Chặn chu kỳ/self-child, xác định thứ tự duyệt và hành vi với node rỗng.


## ✅ Tự kiểm tra

1. Có quan hệ part-whole đệ quy thật sự, hay chỉ là collection phẳng?
2. Leaf và Composite có cùng ý nghĩa cho operation chung không?
3. API quản lý children có đặt trên `Component` hay chỉ trên `Composite`; lựa chọn đó có ép Leaf nhận method vô nghĩa không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 163 (Composite Intent).
- [Refactoring.Guru — Composite](https://refactoring.guru/design-patterns/composite).
