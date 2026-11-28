# Decorator

> **Nhóm GoF:** Structural · **Ý định:** Bọc object cùng interface để ghép trách nhiệm linh hoạt.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Decorator giữ Component cùng interface; ConcreteDecorator thêm trách nhiệm quanh ConcreteComponent hoặc decorator khác.

### Trước khi dùng pattern

Cách trực tiếp là tạo subclass cho từng tổ hợp logging, escaping và formatting; tổ hợp tăng theo cấp số nhân. Decorator xếp các wrapper theo từng instance, nhưng thứ tự wrapper trở thành một phần semantics.

## Cấu trúc và vai trò

- Decorator giữ Component cùng interface
- ConcreteDecorator thêm trách nhiệm quanh ConcreteComponent hoặc decorator khác.

```mermaid
flowchart LR
    Client["Client"] --> D1["Decorator"]
    D1 --> D2["Decorator / Component"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gọi wrapper ngoài → các wrapper ủy quyền vào trong và bổ sung xử lý trên đường đi.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Một `DataSource` được bọc lần lượt bởi compression và encryption; caller vẫn gọi `read/write` cùng interface và thứ tự wrapper quyết định thứ tự xử lý dữ liệu.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Cache, logging, compression, encryption hoặc retry cho service/stream.

## Khi không nên dùng và đánh đổi

Thứ tự bọc tạo hành vi khó kiểm soát; nhiều wrapper khiến debugging phức tạp hơn lợi ích.



### Mapping theo mã nguồn

Conceptual: `Component` là contract; `ConcreteComponent` là lõi; `Decorator` giữ component cùng contract; decorator cụ thể thêm hành vi trước/sau khi ủy quyền. Practical: `InputFormat` được triển khai bởi `TextInput`; `PlainTextFilter`, `MarkdownFormat`, `DangerousHTMLTagsFilter` có thể xếp chồng.

## Quyết định và đánh đổi

Dùng khi cần tổ hợp hành vi theo từng instance và tránh subclass cho mọi tổ hợp. Nếu thứ tự wrapper làm thay đổi semantics, hãy ghi thứ tự trong composition root và kiểm thử từng tổ hợp. Decorator không tự tạo ranh giới bảo mật: HTML escaping phụ thuộc output context; blacklist trong demo không phải sanitizer XSS.

## So sánh với pattern gần

Adapter đổi interface; Proxy kiểm soát truy cập/lifecycle; Decorator thêm trách nhiệm.

## Mẹo áp dụng trong PHP

Mọi wrapper giữ cùng contract; kiểm thử thứ tự, exception và metadata.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Decorator](https://refactoring.guru/design-patterns/decorator).
