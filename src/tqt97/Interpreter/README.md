# Interpreter

> **Nhóm GoF:** Behavioral · **Ý định:** Biểu diễn grammar nhỏ thành biểu thức có thể đánh giá trên context.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Expression định nghĩa evaluate; terminal xử lý ký hiệu cơ sở; nonterminal kết hợp node con; Context cung cấp biến.

### Trước khi dùng pattern

Cách trực tiếp là viết chuỗi điều kiện cho từng biểu thức hoặc dùng `eval()`, khiến grammar khó mở rộng và tạo rủi ro thực thi mã. AST biểu diễn cú pháp bằng node và evaluator chỉ hiểu grammar được phép.

## Cấu trúc và vai trò

- Expression định nghĩa evaluate
- terminal xử lý ký hiệu cơ sở
- nonterminal kết hợp node con
- Context cung cấp biến.

```mermaid
flowchart LR
    Client["Client"] --> AST["Expression tree"]
    AST --> Evaluate["interpret(context)"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client/parser tạo AST → node gốc interpret(context) → node con đánh giá đệ quy → trả kết quả.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Bộ lọc đơn hàng parse `total > 100 AND status = 'paid'` thành AST; evaluator nhận order làm context và thực thi node theo grammar đã giới hạn.

- [Conceptual](Conceptual/index.php) dựng AST boolean trực tiếp để làm rõ terminal/nonterminal expression; [Practical](Practical/index.php) mở rộng cùng ý tưởng với biểu thức ghép và context có biến. Cả hai đều là ví dụ học tập, không phải parser tổng quát.

## Khi nên dùng

Bộ lọc, quy tắc, biểu thức cấu hình hoặc DSL nhỏ.

## Khi không nên dùng và đánh đổi

Grammar lớn, parser/performance phức tạp hoặc input không tin cậy thiếu giới hạn.



### Mapping theo mã nguồn

Conceptual: `Expression` định nghĩa `interpret`; `VariableExpression` là terminal; `AndExpression`/`OrExpression` là nonterminal; `Context` lưu giá trị biến. Practical dùng `AbstractExp`, `VariableExp`, `AndExp`, `OrExp` với cùng phân vai nhưng tên viết tắt.

## Quyết định và đánh đổi

Interpreter hợp với grammar nhỏ, ổn định, có AST tự nhiên. Khi grammar có precedence, lỗi cú pháp, vị trí nguồn hoặc nhiều operator, parser chuyên dụng thường tốt hơn cây class thủ công. Hạn chế input, độ sâu và số node khi biểu thức đến từ người dùng; không dùng `eval()` để thay parser.

## So sánh với pattern gần

Visitor thêm operation lên AST; Interpreter thực thi ngữ nghĩa; parser tạo cây cú pháp.

## Mẹo áp dụng trong PHP

Tách parse/evaluate, giới hạn độ sâu và quyền truy cập context.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Interpreter](https://refactoring.guru/design-patterns/interpreter).
