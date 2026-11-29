# 🧩 Adapter

> **Nhóm GoF:** Structural · **GoF Intent:** Chuyển interface của một class thành interface khác mà client mong đợi, để các class vốn không tương thích có thể làm việc cùng nhau.

**Nói đơn giản:** Giữ nguyên cách phần mềm của bạn gọi dịch vụ, còn Adapter đứng giữa để “phiên dịch” cách gọi và dữ liệu sang định dạng mà thư viện bên ngoài hiểu.

## 🧠 Bài toán cần giải quyết

**Bài toán:** Client đã phụ thuộc vào một hợp đồng ổn định nhưng thư viện ngoài dùng tên hàm, kiểu dữ liệu hoặc ý nghĩa dữ liệu khác; sửa mọi nơi gọi sẽ lan thay đổi.

### Trước khi dùng pattern

Cách trực tiếp thường là thêm nhánh `if` ở mọi nơi gọi vendor API để đổi tên tham số, đơn vị và lỗi. Adapter gom phép đổi một lần tại biên, giữ client nói bằng Target contract.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Target` | Interface mà client đã biết và mong muốn sử dụng. |
| `Adaptee` | Class có sẵn nhưng API không tương thích với `Target`. |
| `Adapter` | Hiện thực `Target`, bọc `Adaptee`, ánh xạ lời gọi, dữ liệu và lỗi. |
| `Client` | Chỉ phụ thuộc `Target`, không cần biết vendor type. |

```mermaid
flowchart LR
    Client["Client"] --> Target["Target interface"]
    Target --> Adapter["Adapter"]
    Adapter --> Adaptee["Adaptee"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client gọi thao tác theo `Target` mà nó đã biết.
2. Adapter đổi lời gọi và dữ liệu sang dạng `Adaptee` yêu cầu.
3. Sau khi thư viện chạy xong, Adapter đổi kết quả về dạng `Target` để client tiếp tục dùng.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Một thư viện cũ trả nhiệt độ Fahrenheit dưới dạng chuỗi, trong khi ứng dụng cần Celsius dạng số; adapter chuyển đơn vị, kiểu dữ liệu và lỗi parse tại biên.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| SDK, payment gateway hoặc thư viện cũ có interface khác contract nội bộ về tên/kiểu tham số, đơn vị, kết quả hay lỗi. | Client đã dùng trực tiếp API ổn định, hoặc chỉ cần đổi tên một method nội bộ. |
| Nhiều client đang lặp cùng một đoạn chuyển đổi ở biên tích hợp. | Mapping phức tạp đến mức làm mất semantics nghiệp vụ; cần thiết kế lại contract thay vì giấu khác biệt sau Adapter. |



### Mapping theo mã nguồn

Conceptual: `Target` là hợp đồng client, `Adaptee` là API có sẵn, `Adapter` chuyển lời gọi. Practical: `Notification` là Target; `EmailNotification` triển khai trực tiếp; `SlackNotification` bọc `SlackApi`, đổi title/message sang chat message. Email chỉ mô phỏng output.

## Quyết định và đánh đổi

Adapter phù hợp khi khác biệt nằm ở biên tích hợp và có thể ánh xạ ổn định. Nếu client cần biết quá nhiều chi tiết vendor hoặc chuyển đổi làm mất semantics, tạo application port riêng và chuẩn hóa lỗi/dữ liệu rõ ràng. Đừng dùng Adapter chỉ để đổi tên một phương thức nội bộ nếu không có ranh giới tương thích thực sự.

## 🔍 So sánh với pattern gần

| Pattern | Chọn khi |
| --- | --- |
| Adapter | Cần đổi interface hiện có sang interface client mong muốn. |
| Decorator | Interface đã đúng; cần thêm trách nhiệm cho object mà không đổi contract. |
| Facade | Cần một API cấp cao hơn để đơn giản hóa việc gọi nhiều phần của subsystem. |
| Proxy | Giữ cùng interface để kiểm soát truy cập, khởi tạo hoặc giao tiếp với object thật. |

## 💡 Mẹo áp dụng trong PHP

Trong PHP thường dùng object adapter qua composition; class adapter kiểu đa kế thừa không phù hợp mô hình kế thừa đơn. Giữ vendor type ở biên, ánh xạ lỗi/đơn vị và contract-test adapter.


## ✅ Tự kiểm tra

1. `Target` mà client cần và interface thật của `Adaptee` khác nhau ở điểm nào?
2. Adapter đã ánh xạ cả ngữ nghĩa, đơn vị và lỗi chưa, hay mới chỉ đổi tên method?
3. Client có còn phải biết vendor type hoặc nhánh đặc biệt của vendor không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 139 (Adapter Intent).
- [Refactoring.Guru — Adapter](https://refactoring.guru/design-patterns/adapter).
