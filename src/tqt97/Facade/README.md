# 🧩 Facade

> **Nhóm GoF:** Structural · **GoF Intent:** Cung cấp interface thống nhất cho một tập interface trong subsystem; interface cấp cao này giúp subsystem dễ sử dụng hơn.

**Nói đơn giản:** Thay vì để client tự gọi nhiều subsystem theo đúng thứ tự, cung cấp một điểm vào cấp cao như `exportReport()` để gom các lời gọi đó. Facade đơn giản hóa cách truy cập; nó không mặc nhiên sở hữu toàn bộ nghiệp vụ.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Client gọi một API đơn giản ở `Facade`; Facade gọi các thành phần chuyên biệt bên dưới theo trình tự phù hợp. Subsystem vẫn có thể được dùng riêng khi cần.

### Trước khi dùng pattern

Cách trực tiếp là để mọi client gọi subsystem theo đúng thứ tự và tự xử lý chi tiết từng bước. Facade cung cấp một use case cấp cao; client cần thao tác sâu vẫn có thể gọi subsystem.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Facade` | Định nghĩa thao tác cấp cao và gọi các interface trong subsystem. |
| Subsystem | Giữ logic/chức năng riêng; không bị thay thế bởi Facade. |
| Client | Dùng Facade cho luồng phổ biến, hoặc gọi subsystem trực tiếp khi cần thao tác chi tiết. |

```mermaid
flowchart LR
    Client["Client"] --> Facade["Facade"]
    Facade --> Subsystem["Subsystem services"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client gọi một thao tác cấp cao trên Facade.
2. Facade gọi các thành phần subsystem theo đúng thứ tự của use case.
3. Facade trả kết quả hoặc lỗi phù hợp về cho client.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

`CheckoutFacade` xác thực giỏ hàng, giữ tồn kho, tính phí, thu tiền và tạo đơn; từng subsystem vẫn có thể được dùng độc lập cho use case khác.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Client thường phải gọi nhiều interface của subsystem theo một luồng; cần một API cấp cao dễ dùng hơn. | Subsystem đã có API đơn giản, hoặc chỉ một client gọi một thao tác trực tiếp. |
| Có thể gom điều phối mà vẫn để nghiệp vụ trong các service/domain thích hợp. | Facade dần thành God Object, chứa mọi use case hoặc ngăn client dùng chức năng subsystem cần thiết. |



### Mapping theo mã nguồn

Conceptual: `Facade` gom chuỗi lời gọi tới `Subsystem1/2`, client không cần biết thứ tự nội bộ. Practical: `YouTubeDownloader` điều phối `YouTube` và `FFMpeg`/`FFMpegVideo`; các bước hiện chỉ là placeholder được in ra.

## Quyết định và đánh đổi

Dùng Facade để tạo entry point theo use case, không biến nó thành nơi chứa toàn bộ nghiệp vụ. Client vẫn có thể dùng subsystem trực tiếp nếu cần thao tác chuyên biệt. Facade cần phản ánh lỗi từng bước và trạng thái hoàn tất thật; output mô phỏng không được trình bày như tải/chuyển đổi thành công.

## 🔍 So sánh với pattern gần

| Pattern | Chọn khi |
| --- | --- |
| Facade | Cần một API cấp cao để client dùng subsystem dễ hơn. |
| Adapter | Interface của một class không khớp interface mà client cần. |
| Mediator | Một tập colleague cần phối hợp tương tác và giảm phụ thuộc trực tiếp lẫn nhau. |

## 💡 Mẹo áp dụng trong PHP

Chia facade theo use case, để nghiệp vụ đúng domain/service, không nhồi toàn bộ logic.


## ✅ Tự kiểm tra

1. Facade có thực sự tạo interface cấp cao hơn, dễ dùng hơn cho subsystem không?
2. Phần nào thuộc điều phối lời gọi, phần nào phải ở subsystem/service nghiệp vụ?
3. Client có còn đường dùng trực tiếp subsystem cho nhu cầu đặc thù không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 185 (Facade Intent).
- [Refactoring.Guru — Facade](https://refactoring.guru/design-patterns/facade).
