# 🏗️ Builder

> **Nhóm GoF:** Creational · **GoF Intent:** Tách quá trình xây dựng object phức tạp khỏi cách biểu diễn object, để cùng một quá trình có thể tạo các cách biểu diễn khác nhau.

**Nói đơn giản:** Thay vì truyền một dãy tham số khó nhớ vào constructor, hãy dựng object qua các bước có tên; điểm `build()` kết thúc quá trình và có thể kiểm tra điều kiện cần thiết trước khi trả kết quả.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** `Builder` nêu các bước; `ConcreteBuilder` giữ dữ liệu trong lúc dựng; `build()` kiểm tra và trả `Product`. `Director` là tùy chọn, dùng khi cần tái sử dụng cùng một quy trình dựng.

### Trước khi dùng pattern

Cách trực tiếp là constructor dài với nhiều tham số tùy chọn hoặc một mảng cấu hình không được kiểm tra. Builder đưa từng lựa chọn thành bước có tên rồi kiểm tra invariant trước khi trả object.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Builder` | Khai báo các bước dựng độc lập với representation cụ thể. |
| `ConcreteBuilder` | Tích lũy dữ liệu và tạo một representation của `Product`. |
| `Product` | Object hoàn chỉnh được trả về sau quá trình dựng. |
| `Director` (tùy chọn) | Gọi các bước theo quy trình dựng có thể dùng lại với nhiều builder. |
| Client | Cung cấp input, chọn builder và nhận product sau khi dựng. |

```mermaid
flowchart LR
    Client["Client"] --> Builder["Builder"]
    Builder --> Product["Product hoàn chỉnh"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client đặt các lựa chọn cần thiết qua những bước có tên.
2. Builder thu thập dữ liệu và kiểm tra các điều kiện bắt buộc khi gọi `build()`.
3. Nếu hợp lệ, builder trả object hoàn chỉnh; nếu thiếu dữ liệu, lỗi được báo tại bước dựng.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

`ReportBuilder` lần lượt nhận tiêu đề, phần nội dung và format; `build()` từ chối báo cáo thiếu phần bắt buộc rồi trả object immutable hoàn chỉnh.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Object có nhiều bước dựng, và cần tách cách dựng khỏi representation; cùng quy trình cần tạo nhiều representation. | Object đơn giản, constructor có ít tham số rõ nghĩa; thêm Builder chỉ tạo thêm class và trạng thái mutable. |
| Nhiều lựa chọn tùy chọn cần tên rõ và validation trước khi trả Product. | Builder được dùng lại nhưng không reset state, khiến dữ liệu lần dựng trước lọt sang lần sau. |



### Mapping theo mã nguồn

Conceptual: `Builder` định nghĩa bước, `ConcreteBuilder1` tạo `Product1`, `Director` tùy chọn tái sử dụng quy trình. Practical: `SQLQueryBuilder` là contract; `MysqlQueryBuilder` và `PostgresQueryBuilder` xây câu truy vấn theo cú pháp từng dialect.

## Quyết định và đánh đổi

Dùng Builder khi số tổ hợp tùy chọn làm constructor khó đọc hoặc cần kiểm tra invariant trước khi tạo object. Với 2–3 tham số bắt buộc, constructor có tên tham số thường rõ hơn. Xác định builder có được tái sử dụng không; nếu có, `reset()` phải tránh dữ liệu lần build trước rò sang product kế tiếp.

## 🔍 So sánh với pattern gần

| Pattern | Chọn khi |
| --- | --- |
| Factory Method | Lớp con cần quyết định class product được tạo trong workflow. |
| Abstract Factory | Cần tạo nhiều product tương thích cùng họ. |
| Builder | Cần điều khiển các bước dựng phức tạp hoặc tạo nhiều representation từ cùng quy trình. |
| Prototype | Cần tạo object mới bằng cách sao chép object mẫu đã có. |

## 💡 Mẹo áp dụng trong PHP

Validate tại build(), quy định reset/clone và dùng tên tham số có nghĩa.

## ✅ Tự kiểm tra

1. Phần dựng object phức tạp đã được tách khỏi representation chưa?
2. Cùng quy trình có thể tạo ít nhất hai representation, hay builder chỉ đang thay constructor dài?
3. Có cần `Director` giữ quy trình dựng dùng lại, hay client gọi trực tiếp các bước rõ hơn?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 97 (Builder Intent).
- [Refactoring.Guru — Builder](https://refactoring.guru/design-patterns/builder).
