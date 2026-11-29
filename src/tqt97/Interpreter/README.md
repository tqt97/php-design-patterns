# 🔄 Interpreter

> **Nhóm GoF:** Behavioral · **GoF Intent:** Với một ngôn ngữ, định nghĩa cách biểu diễn ngữ pháp cùng một interpreter dùng biểu diễn đó để diễn giải các câu trong ngôn ngữ.

**Nói đơn giản:** Biến một quy tắc nhỏ, chẳng hạn `total > 100 AND paid`, thành cây các phép so sánh và logic; mỗi node biết cách tính phần việc của mình.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Cây biểu thức (`Expression`) biểu diễn quy tắc; node lá đọc giá trị từ `Context`, còn node ghép kết hợp kết quả các node con. Parser, nếu cần, là phần riêng chuyển văn bản thành cây.

### Trước khi dùng pattern

Cách trực tiếp là viết chuỗi điều kiện cho từng biểu thức hoặc dùng `eval()`, khiến grammar khó mở rộng và tạo rủi ro thực thi mã. AST biểu diễn cú pháp bằng node và evaluator chỉ hiểu grammar được phép.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Expression` | Khai báo thao tác diễn giải trên `Context`. |
| `TerminalExpression` | Biểu diễn ký hiệu cơ sở trong grammar. |
| `NonterminalExpression` | Kết hợp các expression con theo grammar. |
| `Context` | Cung cấp dữ liệu/biến mà expression cần đọc. |
| Parser (nếu có) | Chuyển input thành expression tree; đây là trách nhiệm tách biệt với Interpreter. |

```mermaid
flowchart LR
    Client["Client"] --> AST["Expression tree"]
    AST --> Evaluate["interpret(context)"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Parser (nếu có) đổi biểu thức đầu vào thành cây node theo grammar được cho phép.
2. Client yêu cầu node gốc đánh giá với dữ liệu trong `Context`.
3. Node ghép gọi các node con; kết quả của chúng được kết hợp thành kết quả cuối.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Bộ lọc đơn hàng parse `total > 100 AND status = 'paid'` thành AST; evaluator nhận order làm context và thực thi node theo grammar đã giới hạn.

- [Conceptual](Conceptual/index.php) dựng AST boolean trực tiếp để làm rõ terminal/nonterminal expression; [Practical](Practical/index.php) mở rộng cùng ý tưởng với biểu thức ghép và context có biến. Cả hai đều là ví dụ học tập, không phải parser tổng quát.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Có ngôn ngữ/DSL nhỏ, grammar ổn định dùng cho biểu thức, bộ lọc hoặc quy tắc miền. | Grammar lớn, có precedence/error reporting phức tạp; parser chuyên dụng dễ bảo trì hơn cây class thủ công. |
| Muốn biểu diễn grammar thành node có thể đánh giá và kiểm soát rõ. | Input không tin cậy nhưng thiếu giới hạn độ sâu, số node, toán tử và dữ liệu được truy cập; tuyệt đối không thay bằng `eval()`. |



### Mapping theo mã nguồn

Conceptual: `Expression` định nghĩa `interpret`; `VariableExpression` là terminal; `AndExpression`/`OrExpression` là nonterminal; `Context` lưu giá trị biến. Practical dùng `AbstractExp`, `VariableExp`, `AndExp`, `OrExp` với cùng phân vai nhưng tên viết tắt.

## Quyết định và đánh đổi

Interpreter hợp với grammar nhỏ, ổn định, có AST tự nhiên. Khi grammar có precedence, lỗi cú pháp, vị trí nguồn hoặc nhiều operator, parser chuyên dụng thường tốt hơn cây class thủ công. Hạn chế input, độ sâu và số node khi biểu thức đến từ người dùng; không dùng `eval()` để thay parser.

## 🔍 So sánh với pattern gần

| Thành phần/pattern | Trách nhiệm | Chọn khi |
| --- | --- | --- |
| Parser | Phân tích cú pháp và tạo expression tree. | Cần chuyển text input thành cấu trúc grammar. |
| Interpreter | Diễn giải/đánh giá expression tree theo ngữ nghĩa. | Cần thực thi grammar nhỏ đã được biểu diễn. |
| Visitor | Thêm operation mới trên các node của tree. | Cấu trúc node ổn định nhưng cần nhiều phép duyệt/xử lý khác nhau. |

## 💡 Mẹo áp dụng trong PHP

Tách parse/evaluate, giới hạn độ sâu và quyền truy cập context.


## ✅ Tự kiểm tra

1. Ngôn ngữ và grammar đủ nhỏ, ổn định để biểu diễn bằng các expression class không?
2. Ai parse input, và interpreter được phép đọc những dữ liệu nào từ `Context`?
3. Có giới hạn độ sâu, số node, toán tử và kiểu dữ liệu để không thực thi grammar ngoài dự kiến không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 243 (Interpreter Intent).
- [Refactoring.Guru — Interpreter](https://refactoring.guru/design-patterns/interpreter).
