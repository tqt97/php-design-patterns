# Chain of Responsibility

> **Nhóm GoF:** Behavioral · **Ý định:** Cho yêu cầu đi qua handler, mỗi handler xử lý hoặc chuyển tiếp.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Handler khai báo xử lý/liên kết; ConcreteHandler xử lý hoặc chuyển tiếp; client dựng chuỗi và định nghĩa fallback.

### Trước khi dùng pattern

Cách trực tiếp là một controller chứa danh sách điều kiện authenticate, giới hạn request và phân quyền. Chain tách từng quyết định thành handler có thể dừng hoặc chuyển tiếp; đổi lại luồng phụ thuộc thứ tự chuỗi.

## Cấu trúc và vai trò

- Handler khai báo xử lý/liên kết
- ConcreteHandler xử lý hoặc chuyển tiếp
- client dựng chuỗi và định nghĩa fallback.

```mermaid
flowchart LR
    Client["Client"] --> H1["Handler 1"]
    H1 --> H2["Handler kế tiếp"]
    H2 --> End["Xử lý hoặc hết chuỗi"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gửi yêu cầu đầu chuỗi → từng handler chọn xử lý/dừng/chuyển tiếp → kết quả hoặc fallback.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

HTTP request đi qua authenticate → rate limit → authorize → controller; mỗi middleware có quyền dừng request hoặc chuyển tiếp kèm request đã cập nhật.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Middleware, nhiều bước kiểm tra, hỗ trợ theo cấp hoặc fallback handler.

## Khi không nên dùng và đánh đổi

Tất cả bước phải chạy theo pipeline bắt buộc; yêu cầu không được bỏ lọt.



### Mapping theo mã nguồn

Conceptual: `Handler` định nghĩa liên kết/chuyển tiếp; `AbstractHandler` cung cấp mặc định; các handler cụ thể quyết định xử lý hay chuyển tiếp. Practical: `Server` dựng chuỗi `ThrottlingMiddleware` → `UserExistsMiddleware` → `RoleCheckMiddleware`; mỗi middleware có thể dừng request.

## Quyết định và đánh đổi

Chọn Chain khi một yêu cầu có thể được xử lý bởi một handler trong tập có thứ tự hoặc bị từ chối ở một bước. Nếu mọi bước bắt buộc phải chạy, pipeline tường minh dễ hiểu hơn. Luôn định nghĩa kết quả khi hết chuỗi, thứ tự đăng ký, khả năng short-circuit và cách quan sát handler nào đã từ chối.

## So sánh với pattern gần

Decorator nối wrapper quanh cùng hành vi; Chain chọn handler/điểm dừng cho request.

## Mẹo áp dụng trong PHP

Định nghĩa rõ continue/stop/fallback, thứ tự và cách quan sát handler đã chạy.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — ChainOfResponsibility](https://refactoring.guru/design-patterns/chain-of-responsibility).
