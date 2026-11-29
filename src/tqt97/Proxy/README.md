# 🧩 Proxy

> **Nhóm GoF:** Structural · **GoF Intent:** Cung cấp object đại diện hoặc giữ chỗ cho một object khác để kiểm soát quyền truy cập vào object đó.

**Nói đơn giản:** Client gọi một object đại diện có cùng cách dùng; object này kiểm tra hoặc chuẩn bị trước khi chuyển lời gọi tới object thật.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Client và `Proxy` cùng dùng `Subject`; proxy thực hiện chính sách cần thiết (như kiểm tra quyền hoặc tải trễ), rồi mới ủy quyền cho `RealSubject`.

### Trước khi dùng pattern

Cách trực tiếp là trộn cache, lazy loading hoặc kiểm tra truy cập vào RealSubject và mọi client. Proxy giữ cùng contract, đặt kiểm soát trước lời gọi tới subject thật.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Subject` | Contract client sử dụng. |
| `RealSubject` | Object cung cấp chức năng thật. |
| `Proxy` | Cùng hiện thực `Subject`, kiểm soát truy cập/lifecycle rồi chuyển tiếp tới `RealSubject`. |
| Client | Gọi qua contract chung mà không cần biết proxy đang đại diện cho object nào. |

```mermaid
flowchart LR
    Client["Client"] --> Proxy["Proxy"]
    Proxy --> Subject["RealSubject"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client gọi phương thức trên Proxy qua `Subject` như khi gọi object thật.
2. Proxy áp dụng điều kiện cần thiết, ví dụ kiểm tra quyền hoặc tải object thật khi cần.
3. Proxy chuyển tiếp lời gọi và trả kết quả theo cùng contract; lỗi/chi phí truy cập vẫn cần được cân nhắc.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

`InvoiceProxy` trì hoãn tải chi tiết hóa đơn đến lần đọc đầu và kiểm tra quyền theo user trước khi chuyển thao tác tới repository thật.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Cần đại diện cho object khác để kiểm soát quyền truy cập, khởi tạo trễ, cache hoặc giao tiếp từ xa. | Object đã rẻ và an toàn để gọi trực tiếp; proxy chỉ thêm một lớp forwarding không có chính sách cụ thể. |
| Client nên giữ cùng `Subject` interface trong khi quyền/lifecycle nằm ở lớp trung gian. | Proxy che latency, lỗi mạng hoặc dữ liệu cache cũ; hoặc bị xem là cơ chế authorization duy nhất. |



### Mapping theo mã nguồn

Conceptual: `Proxy` và `RealSubject` cùng `Subject`; proxy kiểm soát việc chuyển lời gọi. Practical: `CachingDownloader` triển khai `Downloader`, bọc `SimpleDownloader` và cache nội dung tải.

## Quyết định và đánh đổi

Chọn Proxy khi muốn giữ cùng contract nhưng kiểm soát lazy loading, cache, remote access hoặc quyền. Cache cần key đúng, TTL/invalidation và xử lý lỗi; proxy mạng phải làm lộ latency/failure. Không xem proxy ở tầng ứng dụng là cơ chế authorization duy nhất nếu server/backend không kiểm tra quyền.

## 🔍 So sánh với pattern gần

| Pattern | Interface so với object gốc | Mục đích chính |
| --- | --- | --- |
| Proxy | Thường giữ cùng interface. | Đại diện object để kiểm soát truy cập/lifecycle. |
| Decorator | Giữ cùng interface. | Bổ sung trách nhiệm/hành vi cho object. |
| Adapter | Chuyển sang interface khác. | Làm API không tương thích sử dụng được với client. |

## 💡 Mẹo áp dụng trong PHP

Giữ contract, làm lộ chi phí IO khi phù hợp; authorization vẫn phải enforce phía server.


## ✅ Tự kiểm tra

1. Object nào được đại diện, và điều gì khiến lời gọi cần bị kiểm soát?
2. Proxy có giữ cùng `Subject` contract và chuyển tiếp đúng kết quả/lỗi không?
3. Cache invalidation, chi phí IO và kiểm tra quyền ở server/backend đã được xử lý chưa?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 207 (Proxy Intent).
- [Refactoring.Guru — Proxy](https://refactoring.guru/design-patterns/proxy).
