# Iterator

> **Nhóm GoF:** Behavioral · **Ý định:** Duyệt collection mà không để lộ cấu trúc lưu trữ.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Iterator giữ vị trí duyệt; Aggregate tạo iterator; client duyệt qua protocol thay vì truy cập representation.

### Trước khi dùng pattern

Cách trực tiếp là client truy cập array/index hoặc tự biết collection đang đọc từ file, cây hay database. Iterator chuẩn hóa thao tác next/current và che cơ chế lưu trữ.

## Cấu trúc và vai trò

- Iterator giữ vị trí duyệt
- Aggregate tạo iterator
- client duyệt qua protocol thay vì truy cập representation.

```mermaid
flowchart LR
    Client["Client"] --> Iterator["Iterator protocol"]
    Iterator --> Aggregate["Aggregate elements"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client tạo iterator → kiểm tra current/valid và tiến next → kết thúc khi collection cạn.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

`OrderCollection` cung cấp iterator phân trang từ database để client duyệt từng order mà không tải toàn bộ kết quả vào RAM.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Collection lớn, stream, DB cursor hoặc nhiều cấu trúc dùng chung traversal API.

## Khi không nên dùng và đánh đổi

foreach đã đủ; vòng đời resource, mutation hoặc lazy one-shot gây bất ngờ.



### Mapping theo mã nguồn

Conceptual: `WordsCollection` cung cấp iterator riêng `AlphabeticalOrderIterator`, ẩn cấu trúc collection. Practical: `CsvIterator` chuyển từng record CSV thành phần tử duyệt, tránh buộc client xử lý chi tiết đọc dòng.

## Quyết định và đánh đổi

Dùng Iterator khi muốn nhiều cách duyệt hoặc che cấu trúc lưu trữ. PHP `foreach` với `Iterator`/`IteratorAggregate` thường đủ; generator phù hợp luồng một chiều, ít state. Làm rõ iterator có snapshot hay nhìn thấy thay đổi collection, và hành vi khi file lỗi hoặc không mở được.

## So sánh với pattern gần

Generator là cách tạo Iterator trong PHP; Visitor thêm operations lên cấu trúc.

## Mẹo áp dụng trong PHP

Quy định snapshot/live view, exhaustion, đóng cursor và tránh N+1.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Iterator](https://refactoring.guru/design-patterns/iterator).
