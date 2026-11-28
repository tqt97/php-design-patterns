# Proxy

> **Nhóm GoF:** Structural · **Ý định:** Đại diện cùng interface để kiểm soát truy cập, khởi tạo hoặc giao tiếp.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Proxy và RealSubject cùng Subject contract; Proxy kiểm soát truy cập/lazy loading/remote call trước khi chuyển tiếp.

### Trước khi dùng pattern

Cách trực tiếp là trộn cache, lazy loading hoặc kiểm tra truy cập vào RealSubject và mọi client. Proxy giữ cùng contract, đặt kiểm soát trước lời gọi tới subject thật.

## Cấu trúc và vai trò

- Proxy và RealSubject cùng Subject contract
- Proxy kiểm soát truy cập/lazy loading/remote call trước khi chuyển tiếp.

```mermaid
flowchart LR
    Client["Client"] --> Proxy["Proxy"]
    Proxy --> Subject["RealSubject"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gọi proxy → proxy áp chính sách hoặc khởi tạo real subject → trả kết quả theo Subject.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

`InvoiceProxy` trì hoãn tải chi tiết hóa đơn đến lần đọc đầu và kiểm tra quyền theo user trước khi chuyển thao tác tới repository thật.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Lazy loading, authorization, cache hay remote service proxy.

## Khi không nên dùng và đánh đổi

Proxy che chi phí/lỗi mạng hoặc bị coi là ranh giới bảo mật duy nhất.



### Mapping theo mã nguồn

Conceptual: `Proxy` và `RealSubject` cùng `Subject`; proxy kiểm soát việc chuyển lời gọi. Practical: `CachingDownloader` triển khai `Downloader`, bọc `SimpleDownloader` và cache nội dung tải.

## Quyết định và đánh đổi

Chọn Proxy khi muốn giữ cùng contract nhưng kiểm soát lazy loading, cache, remote access hoặc quyền. Cache cần key đúng, TTL/invalidation và xử lý lỗi; proxy mạng phải làm lộ latency/failure. Không xem proxy ở tầng ứng dụng là cơ chế authorization duy nhất nếu server/backend không kiểm tra quyền.

## So sánh với pattern gần

Decorator chủ yếu thêm trách nhiệm; Proxy kiểm soát lifecycle/access; Adapter đổi interface.

## Mẹo áp dụng trong PHP

Giữ contract, làm lộ chi phí IO khi phù hợp; authorization vẫn phải enforce phía server.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Proxy](https://refactoring.guru/design-patterns/proxy).
