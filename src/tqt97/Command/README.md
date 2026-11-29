# 🔄 Command

> **Nhóm GoF:** Behavioral · **GoF Intent:** Đóng gói request thành object để tham số hóa client bằng request khác nhau, xếp hàng/ghi log request và hỗ trợ thao tác có thể hoàn tác.

**Nói đơn giản:** Biến một hành động thành object có thể cất giữ và chuyển đi; nơi tạo yêu cầu không cần trực tiếp thực hiện nghiệp vụ ngay lúc đó.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** `Command` giữ dữ liệu và biết gọi `Receiver`; `Invoker` quyết định khi nào chạy command. Việc tạo yêu cầu và việc thực hiện yêu cầu được tách rời.

### Trước khi dùng pattern

Cách trực tiếp là truyền callback tùy ý cho queue hoặc nhét logic vào nút bấm. Command đặt yêu cầu và dữ liệu thành object có contract, giúp invoker lưu hoặc trì hoãn nó.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Command` | Khai báo thao tác thực thi. |
| `ConcreteCommand` | Giữ `Receiver` và dữ liệu cần thiết cho request. |
| `Receiver` | Thực hiện nghiệp vụ thật; không phải queue hay nút bấm. |
| `Invoker` | Gọi/lưu command mà không cần biết chi tiết nghiệp vụ của receiver. |
| Client | Tạo command và nối command với receiver. |

```mermaid
flowchart LR
    Client["Client"] --> Command["Command"]
    Invoker["Invoker"] --> Command
    Command --> Receiver["Receiver"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client tạo command gồm thao tác cần làm và dữ liệu của thao tác đó.
2. Invoker quyết định chạy ngay, lưu lại hay đưa command vào hàng đợi.
3. Khi được chạy, command gọi nghiệp vụ ở receiver và trả/ghi nhận kết quả.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Nút gửi email tạo `SendEmailCommand`; worker chạy sau, ghi trạng thái và retry có kiểm soát thay vì giữ logic email bên trong UI button.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Request cần được lưu, xếp lịch, ghi log, retry hoặc hoàn tác độc lập với nơi khởi tạo. | Chỉ gọi một hàm đồng bộ, không cần lưu hay trì hoãn; command class chỉ thêm ceremony. |
| Invoker cần thao tác trên nhiều loại request qua cùng một interface. | Command được serialize nhưng payload/version/trust boundary không được kiểm soát, hoặc retry không idempotent. |



### Mapping theo mã nguồn

Conceptual: `Command` đóng gói yêu cầu; `Invoker` gọi nó; `Receiver` chứa nghiệp vụ. Practical: `Queue` lưu/thực thi `WebScrapingCommand` và các command IMDb chuyên biệt; command giữ dữ liệu để worker chạy sau.

## Quyết định và đánh đổi

Dùng Command khi cần trì hoãn, xếp hàng, ghi audit hoặc retry. Nếu command được serialize, dữ liệu phải versioned và chỉ deserialize nguồn tin cậy/allow-list; không lưu object tùy ý. Retry chỉ an toàn khi thao tác idempotent hoặc có deduplication key; undo cần lưu đủ thông tin bù trừ, không chỉ tên command.

## 🔍 So sánh với pattern gần

| Pattern | Đóng gói điều gì? | Chọn khi |
| --- | --- | --- |
| Command | Một request cụ thể cùng dữ liệu cần thực thi. | Cần queue, log, trì hoãn, retry hoặc undo request. |
| Strategy | Một thuật toán trong họ thuật toán thay thế được. | Cần đổi cách tính toán nhưng không lưu request như một hành động. |
| Memento | Snapshot state của object. | Cần khôi phục state trước đó, không phải phát lại hành động. |

## 💡 Mẹo áp dụng trong PHP

Version payload, thiết kế retry idempotent, xác định lỗi và ý nghĩa undo.


## ✅ Tự kiểm tra

1. Request có cần tồn tại như dữ liệu sau khi client tạo nó không (queue, log, retry hoặc undo)?
2. `Invoker`, `Command` và `Receiver` có trách nhiệm tách biệt, hay command đang chứa toàn bộ nghiệp vụ?
3. Retry có idempotent/deduplicated không; undo có đủ thông tin để hoàn tác tác động không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 233 (Command Intent).
- [Refactoring.Guru — Command](https://refactoring.guru/design-patterns/command).
