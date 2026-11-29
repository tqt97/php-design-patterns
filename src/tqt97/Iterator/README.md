# 🔄 Iterator

> **Nhóm GoF:** Behavioral · **GoF Intent:** Cung cấp cách truy cập tuần tự các phần tử của aggregate object mà không để lộ cách biểu diễn bên trong nó.

**Nói đơn giản:** Cho phép người dùng đi lần lượt qua các phần tử mà không cần biết chúng đang nằm trong mảng, cây hay được tải từng trang từ database.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** `Iterator` giữ vị trí hiện tại và cung cấp cách lấy phần tử kế tiếp; collection tạo iterator phù hợp với cách lưu trữ của nó. Client chỉ dùng giao thức duyệt.

### Trước khi dùng pattern

Cách trực tiếp là client truy cập array/index hoặc tự biết collection đang đọc từ file, cây hay database. Iterator chuẩn hóa thao tác next/current và che cơ chế lưu trữ.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Iterator` | Giữ trạng thái duyệt; cung cấp cách đọc phần tử hiện tại và tiến tới phần tử kế tiếp. |
| `Aggregate` | Tạo/cung cấp iterator cho các phần tử của nó. |
| Client | Duyệt qua protocol, không truy cập trực tiếp array, node, cursor hoặc representation. |

```mermaid
flowchart LR
    Client["Client"] --> Iterator["Iterator protocol"]
    Iterator --> Aggregate["Aggregate elements"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Collection tạo iterator biết cách duyệt chính collection đó.
2. Client lấy phần tử hiện tại rồi yêu cầu iterator chuyển tới phần tử kế tiếp.
3. Khi không còn phần tử, iterator báo kết thúc; client không cần truy cập cấu trúc lưu trữ bên trong.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

`OrderCollection` cung cấp iterator phân trang từ database để client duyệt từng order mà không tải toàn bộ kết quả vào RAM.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Client cần traversal API thống nhất cho array, cây, stream hoặc dữ liệu phân trang mà không biết cách lưu trữ. | `foreach`/`IteratorAggregate` hoặc generator đã thể hiện cách duyệt rõ ràng; iterator riêng không thêm abstraction hữu ích. |
| Cần traversal state riêng hoặc lazy access, ví dụ DB cursor. | Resource không được đóng khi duyệt hết/dừng sớm, hoặc semantics snapshot/live view không được xác định. |



### Mapping theo mã nguồn

Conceptual: `WordsCollection` cung cấp iterator riêng `AlphabeticalOrderIterator`, ẩn cấu trúc collection. Practical: `CsvIterator` chuyển từng record CSV thành phần tử duyệt, tránh buộc client xử lý chi tiết đọc dòng.

## Quyết định và đánh đổi

Dùng Iterator khi muốn nhiều cách duyệt hoặc che cấu trúc lưu trữ. PHP `foreach` với `Iterator`/`IteratorAggregate` thường đủ; generator phù hợp luồng một chiều, ít state. Làm rõ iterator có snapshot hay nhìn thấy thay đổi collection, và hành vi khi file lỗi hoặc không mở được.

## 🔍 So sánh với pattern gần

| Cách tiếp cận | Chọn khi |
| --- | --- |
| `foreach` trên `Iterator`/`IteratorAggregate` | Cần traversal chuẩn của một collection; thường là lựa chọn đơn giản nhất trong PHP. |
| Generator | Cần tạo luồng tuần tự/lazy một chiều mà không giữ toàn bộ kết quả trong bộ nhớ. |
| Iterator tùy chỉnh | Cần traversal state, nhiều cách duyệt hoặc che representation/resource đặc thù. |
| Visitor | Cần thêm operation trên các loại node; không phải để điều khiển cách duyệt collection. |

## 💡 Mẹo áp dụng trong PHP

Quy định snapshot/live view, exhaustion, đóng cursor và tránh N+1.


## ✅ Tự kiểm tra

1. Iterator đang ẩn cấu trúc lưu trữ nào và có thật sự cần iterator riêng thay vì `foreach`/generator không?
2. Iterator là snapshot hay nhìn thấy thay đổi của aggregate trong lúc duyệt?
3. Ai đóng cursor/file khi duyệt hết, bị dừng sớm hoặc xảy ra exception?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 257 (Iterator Intent).
- [Refactoring.Guru — Iterator](https://refactoring.guru/design-patterns/iterator).
