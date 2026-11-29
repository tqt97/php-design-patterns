# 🧩 Decorator

> **Nhóm GoF:** Structural · **GoF Intent:** Gắn thêm trách nhiệm cho object một cách linh hoạt; cung cấp lựa chọn mở rộng chức năng thay cho kế thừa lớp con.

**Nói đơn giản:** Bọc một object bằng các lớp có cùng interface để thêm từng chức năng khi cần; client vẫn gọi object như trước.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Mỗi `Decorator` vừa là `Component` đối với client, vừa giữ một `Component` bên trong. Nó có thể xử lý trước/sau khi chuyển lời gọi vào trong; nhiều lớp bọc có thể xếp chồng.

### Trước khi dùng pattern

Cách trực tiếp là tạo subclass cho từng tổ hợp logging, escaping và formatting; tổ hợp tăng theo cấp số nhân. Decorator xếp các wrapper theo từng instance, nhưng thứ tự wrapper trở thành một phần semantics.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Component` | Interface chung của object gốc và lớp bọc. |
| `ConcreteComponent` | Cung cấp chức năng ban đầu cần mở rộng. |
| `Decorator` | Giữ một `Component` và cùng hiện thực interface đó. |
| `ConcreteDecorator` | Bổ sung xử lý trước/sau khi ủy quyền; nhiều decorator có thể xếp chồng. |

```mermaid
flowchart LR
    Client["Client"] --> D1["Decorator"]
    D1 --> D2["Decorator / Component"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client gọi object bọc ngoài cùng qua interface quen thuộc.
2. Mỗi decorator có thể xử lý trước lời gọi, chuyển tiếp vào trong, rồi xử lý kết quả.
3. Các decorator lần lượt trả kết quả ra ngoài; thứ tự bọc quyết định thứ tự xử lý.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Một `DataSource` được bọc lần lượt bởi compression và encryption; caller vẫn gọi `read/write` cùng interface và thứ tự wrapper quyết định thứ tự xử lý dữ liệu.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Cần gắn trách nhiệm bổ sung theo từng instance hoặc kết hợp tính năng khi chạy, không sửa class gốc. | Tính năng luôn bật cho mọi instance; một class rõ ràng hoặc một service đơn giản dễ đọc hơn. |
| Nhiều tổ hợp behavior khiến subclass cho từng tổ hợp tăng nhanh. | Wrapper quá nhiều, thứ tự tác động khó hiểu, hoặc decorator bị dùng như middleware toàn ứng dụng mà không có contract phù hợp. |



### Mapping theo mã nguồn

Conceptual: `Component` là contract; `ConcreteComponent` là lõi; `Decorator` giữ component cùng contract; decorator cụ thể thêm hành vi trước/sau khi ủy quyền. Practical: `InputFormat` được triển khai bởi `TextInput`; `PlainTextFilter`, `MarkdownFormat`, `DangerousHTMLTagsFilter` có thể xếp chồng.

## Quyết định và đánh đổi

Dùng khi cần tổ hợp hành vi theo từng instance và tránh subclass cho mọi tổ hợp. Nếu thứ tự wrapper làm thay đổi semantics, hãy ghi thứ tự trong composition root và kiểm thử từng tổ hợp. Decorator không tự tạo ranh giới bảo mật: HTML escaping phụ thuộc output context; blacklist trong demo không phải sanitizer XSS.

## 🔍 So sánh với pattern gần

| Pattern | Giữ cùng interface? | Mục đích chính |
| --- | --- | --- |
| Decorator | Có | Thêm trách nhiệm linh hoạt cho object. |
| Adapter | Không nhất thiết | Chuyển interface hiện hữu sang interface client cần. |
| Proxy | Có | Đại diện object khác để kiểm soát truy cập/lifecycle. |
| Composite | Có thể | Tổ chức object thành cây part-whole thay vì bọc một object. |

## 💡 Mẹo áp dụng trong PHP

Mọi wrapper giữ cùng contract; kiểm thử thứ tự, exception và metadata.


## ✅ Tự kiểm tra

1. Có cần gắn trách nhiệm vào từng instance khi chạy, hay một subclass tĩnh đã đủ?
2. Wrapper có giữ nguyên `Component` contract để client không cần biết object đã được bọc không?
3. Thứ tự bọc, exception và side effect giữa các decorator có được xác định rõ không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 175 (Decorator Intent).
- [Refactoring.Guru — Decorator](https://refactoring.guru/design-patterns/decorator).
