# Builder

> **Nhóm GoF:** Creational · **Ý định:** Dựng object phức tạp theo bước và giữ invariant trước khi hoàn tất.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Builder khai báo bước; ConcreteBuilder tích lũy trạng thái và tạo Product; Director tùy chọn định nghĩa quy trình dựng.

### Trước khi dùng pattern

Cách trực tiếp là constructor dài với nhiều tham số tùy chọn hoặc một mảng cấu hình không được kiểm tra. Builder đưa từng lựa chọn thành bước có tên rồi kiểm tra invariant trước khi trả object.

## Cấu trúc và vai trò

- Builder khai báo bước
- ConcreteBuilder tích lũy trạng thái và tạo Product
- Director tùy chọn định nghĩa quy trình dựng.

```mermaid
flowchart LR
    Client["Client"] --> Builder["Builder"]
    Builder --> Product["Product hoàn chỉnh"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client cấu hình builder → các bước thu thập dữ liệu → build() kiểm tra invariant và trả Product.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

`ReportBuilder` lần lượt nhận tiêu đề, phần nội dung và format; `build()` từ chối báo cáo thiếu phần bắt buộc rồi trả object immutable hoàn chỉnh.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Request, report, cấu hình nhiều tùy chọn hoặc object cần validation tập trung.

## Khi không nên dùng và đánh đổi

Object có ít tham số đơn giản; builder mutable bị tái sử dụng lẫn state.



### Mapping theo mã nguồn

Conceptual: `Builder` định nghĩa bước, `ConcreteBuilder1` tạo `Product1`, `Director` tùy chọn tái sử dụng quy trình. Practical: `SQLQueryBuilder` là contract; `MysqlQueryBuilder` và `PostgresQueryBuilder` xây câu truy vấn theo cú pháp từng dialect.

## Quyết định và đánh đổi

Dùng Builder khi số tổ hợp tùy chọn làm constructor khó đọc hoặc cần kiểm tra invariant trước khi tạo object. Với 2–3 tham số bắt buộc, constructor có tên tham số thường rõ hơn. Xác định builder có được tái sử dụng không; nếu có, `reset()` phải tránh dữ liệu lần build trước rò sang product kế tiếp.

## So sánh với pattern gần

Factory chọn/tạo loại; Builder điều khiển quá trình cấu hình; Prototype sao chép mẫu.

## Mẹo áp dụng trong PHP

Validate tại build(), quy định reset/clone và dùng tên tham số có nghĩa.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Builder](https://refactoring.guru/design-patterns/builder).
