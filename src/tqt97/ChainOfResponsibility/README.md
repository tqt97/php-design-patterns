# 🔄 Chain of Responsibility

> **Nhóm GoF:** Behavioral · **GoF Intent:** Giảm phụ thuộc giữa bên gửi request và bên nhận bằng cách cho nhiều object cơ hội xử lý; nối các receiver thành chuỗi và chuyển request cho đến khi một object xử lý nó.

**Nói đơn giản:** Gửi yêu cầu vào đầu một chuỗi; mỗi nơi nhận thử xử lý, và chỉ chuyển tiếp nếu nó không thể xử lý. Chuỗi có thể kết thúc khi đã có nơi nhận phù hợp.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Mỗi `Handler` biết xử lý yêu cầu hoặc chuyển tiếp. Client lắp thứ tự các handler và quyết định việc gì xảy ra nếu không ai nhận xử lý.

### Trước khi dùng pattern

Cách trực tiếp là một controller chứa danh sách điều kiện authenticate, giới hạn request và phân quyền. Chain tách từng quyết định thành handler có thể dừng hoặc chuyển tiếp; đổi lại luồng phụ thuộc thứ tự chuỗi.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Handler` | Khai báo thao tác xử lý và liên kết tới handler kế tiếp. |
| `ConcreteHandler` | Xử lý request hoặc chuyển tiếp nếu không nhận xử lý. |
| Client/configuration | Lắp chuỗi theo thứ tự và quy định fallback khi request đi hết chuỗi. |
| Sender | Gửi request vào chuỗi mà không cần biết receiver cuối cùng. |

```mermaid
flowchart LR
    Client["Client"] --> H1["Handler 1"]
    H1 --> H2["Handler kế tiếp"]
    H2 --> End["Xử lý hoặc hết chuỗi"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client gửi request cho handler đầu tiên mà không cần biết ai sẽ xử lý.
2. Handler hiện tại xử lý request hoặc chuyển nó tới handler kế tiếp.
3. Nếu hết chuỗi mà chưa ai nhận, fallback đã định sẽ xử lý trường hợp đó.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Một HTTP request đi qua middleware xác thực → giới hạn tần suất → phân quyền; mỗi bước có thể từ chối và dừng request, hoặc chuyển request đã cập nhật cho bước tiếp theo. Đây là biến thể pipeline: một request có thể được nhiều middleware xử lý; trong mô hình GoF, request thường tiếp tục cho đến khi một handler nhận xử lý.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Sender không biết receiver nào xử lý; một trong nhiều handler có thể nhận request hoặc từ chối và dừng. | Mọi bước đều bắt buộc chạy theo cùng một pipeline; gọi tuần tự tường minh có thể dễ hiểu hơn. |
| Có fallback theo mức độ cụ thể, như hỗ trợ cấp 1 chuyển lên cấp 2 nếu không xử lý được. | Chuỗi handler không có thứ tự/fallback rõ; request có thể lọt qua hoặc bị xử lý lặp. |



### Mapping theo mã nguồn

Conceptual: `Handler` định nghĩa liên kết/chuyển tiếp; `AbstractHandler` cung cấp mặc định; các handler cụ thể quyết định xử lý hay chuyển tiếp. Practical: `Server` dựng chuỗi `ThrottlingMiddleware` → `UserExistsMiddleware` → `RoleCheckMiddleware`; mỗi middleware có thể dừng request.

## Quyết định và đánh đổi

Chọn Chain khi một yêu cầu có thể được xử lý bởi một handler trong tập có thứ tự hoặc bị từ chối ở một bước. Nếu mọi bước bắt buộc phải chạy, pipeline tường minh dễ hiểu hơn. Luôn định nghĩa kết quả khi hết chuỗi, thứ tự đăng ký, khả năng short-circuit và cách quan sát handler nào đã từ chối.

## 🔍 So sánh với pattern gần

| Pattern | Chọn khi |
| --- | --- |
| Chain of Responsibility | Một handler có thể nhận xử lý request; nếu không thì chuyển tiếp đến handler kế tiếp. |
| Middleware/Pipeline | Mỗi bước đều xử lý request theo thứ tự và thường chuyển kết quả cho bước sau. |
| Decorator | Các wrapper đều bọc cùng object để thêm hành vi, không phải cạnh tranh nhận request. |
| Mediator | Cần điều phối tương tác giữa nhiều colleague, không phải chuyển một request dọc chuỗi handler. |

## 💡 Mẹo áp dụng trong PHP

Định nghĩa rõ continue/stop/fallback, thứ tự và cách quan sát handler đã chạy.


## ✅ Tự kiểm tra

1. Một handler sẽ nhận xử lý request, hay mọi bước phải chạy như pipeline bắt buộc?
2. Chuỗi kết thúc thế nào nếu không handler nào nhận request: fallback, lỗi hay bỏ qua?
3. Thứ tự handler có ảnh hưởng quyền hạn hoặc kết quả không, và có test cho thứ tự đó chưa?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 223 (Chain of Responsibility Intent).
- [Refactoring.Guru — ChainOfResponsibility](https://refactoring.guru/design-patterns/chain-of-responsibility).
