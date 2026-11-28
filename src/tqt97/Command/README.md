# Command

> **Nhóm GoF:** Behavioral · **Ý định:** Đóng gói yêu cầu thành object để gọi trễ, xếp hàng, ghi nhận hoặc undo.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Command giữ receiver/tham số; Receiver thực thi nghiệp vụ; Invoker quyết định lúc gọi; client tạo command.

### Trước khi dùng pattern

Cách trực tiếp là truyền callback tùy ý cho queue hoặc nhét logic vào nút bấm. Command đặt yêu cầu và dữ liệu thành object có contract, giúp invoker lưu hoặc trì hoãn nó.

## Cấu trúc và vai trò

- Command giữ receiver/tham số
- Receiver thực thi nghiệp vụ
- Invoker quyết định lúc gọi
- client tạo command.

```mermaid
flowchart LR
    Client["Client"] --> Command["Command"]
    Invoker["Invoker"] --> Command
    Command --> Receiver["Receiver"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client tạo command → invoker lưu/xếp hàng/thực thi → command gọi receiver → kết quả được ghi nhận.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Nút gửi email tạo `SendEmailCommand`; worker chạy sau, ghi trạng thái và retry có kiểm soát thay vì giữ logic email bên trong UI button.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Job queue, toolbar, retry, audit hay undo/redo.

## Khi không nên dùng và đánh đổi

Chỉ gọi một hàm đồng bộ đơn giản và không cần lưu/trì hoãn yêu cầu.



### Mapping theo mã nguồn

Conceptual: `Command` đóng gói yêu cầu; `Invoker` gọi nó; `Receiver` chứa nghiệp vụ. Practical: `Queue` lưu/thực thi `WebScrapingCommand` và các command IMDb chuyên biệt; command giữ dữ liệu để worker chạy sau.

## Quyết định và đánh đổi

Dùng Command khi cần trì hoãn, xếp hàng, ghi audit hoặc retry. Nếu command được serialize, dữ liệu phải versioned và chỉ deserialize nguồn tin cậy/allow-list; không lưu object tùy ý. Retry chỉ an toàn khi thao tác idempotent hoặc có deduplication key; undo cần lưu đủ thông tin bù trừ, không chỉ tên command.

## So sánh với pattern gần

Strategy chọn thuật toán; Command là một yêu cầu cụ thể có thể lưu/phát đi; Memento chụp state.

## Mẹo áp dụng trong PHP

Version payload, thiết kế retry idempotent, xác định lỗi và ý nghĩa undo.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Command](https://refactoring.guru/design-patterns/command).
