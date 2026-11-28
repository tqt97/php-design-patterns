# Prototype

> **Nhóm GoF:** Creational · **Ý định:** Tạo object mới bằng clone từ prototype đã cấu hình.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Prototype cung cấp clone; concrete prototype định nghĩa sao chép; client tùy biến bản sao sau khi clone.

### Trước khi dùng pattern

Cách trực tiếp là dựng lại object phức tạp từ đầu hoặc sao chép thủ công từng field ở nhiều nơi. Prototype gom quy tắc clone, nhưng phải quyết định rõ shallow/deep copy.

## Cấu trúc và vai trò

- Prototype cung cấp clone
- concrete prototype định nghĩa sao chép
- client tùy biến bản sao sau khi clone.

```mermaid
flowchart LR
    Client["Client"] --> Prototype["Prototype"]
    Prototype --> Clone["Cloned object"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client lấy prototype → clone → làm mới identity/state riêng → dùng object mới.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Hệ thống campaign clone một mẫu email đã có theme và layout, sau đó thay tiêu đề, người nhận và ID để tạo campaign mới.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Template cấu hình phức tạp, biến thể gần giống nhau hoặc khởi tạo tốn kém.

## Khi không nên dùng và đánh đổi

Khởi tạo rẻ hoặc object giữ resource không thể sao chép đúng.



### Mapping theo mã nguồn

Conceptual: `Prototype` khai báo clone; `ComponentWithBackReference` minh họa liên kết cần cập nhật sau clone. Practical: `Page` clone nội dung và cần gắn `Author` phù hợp; xem kỹ shallow/deep copy.

## Quyết định và đánh đổi

Dùng Prototype khi tạo object từ cấu hình mẫu rẻ hơn dựng lại hoặc số loại cấu hình mở rộng. `clone` mặc định trong PHP là shallow; object con vẫn có thể bị chia sẻ. Cài `__clone()` hoặc factory copy có chủ đích, rồi kiểm tra identity của các collaborator và back-reference.

## So sánh với pattern gần

Builder dựng theo bước; Prototype nhân bản trạng thái hiện có; Factory chọn loại tạo.

## Mẹo áp dụng trong PHP

Trong PHP xử lý __clone, nested mutable object, ID và tài nguyên ownership.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Prototype](https://refactoring.guru/design-patterns/prototype).
