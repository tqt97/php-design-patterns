# Template Method

> **Nhóm GoF:** Behavioral · **Ý định:** Định nghĩa skeleton thuật toán, cho subclass tùy biến một số bước.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** AbstractClass giữ skeleton và gọi primitive/hook; ConcreteClass override các bước thay đổi, giữ thứ tự tổng thể.

### Trước khi dùng pattern

Cách trực tiếp là sao chép toàn workflow cho từng loại importer, khiến sửa thứ tự bước phải sửa nhiều bản. Template Method giữ skeleton một lần và cho subclass thay bước có chủ đích.

## Cấu trúc và vai trò

- AbstractClass giữ skeleton và gọi primitive/hook
- ConcreteClass override các bước thay đổi, giữ thứ tự tổng thể.

```mermaid
flowchart LR
    Client["Client"] --> Template["Template method"]
    Template --> Steps["Subclass steps / hooks"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client gọi template method → base class điều khiển trình tự → subclass thực hiện bước biến thể.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Base importer cố định bước đọc → validate → persist; CSV và XML subclass cung cấp parser riêng, không được đổi thứ tự validation và lưu.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Import/export nhiều định dạng có trình tự chung và bước thay thế được.

## Khi không nên dùng và đánh đổi

Các bước cần thay độc lập runtime hoặc inheritance tạo quá nhiều hook.



### Mapping theo mã nguồn

Conceptual: `AbstractClass` cố định skeleton; `ConcreteClass1/2` triển khai primitive operation/hook. Practical: `SocialNetwork` định nghĩa workflow; các lớp Facebook/Twitter thay bước đặc thù, phần gọi dịch vụ chỉ mô phỏng.

## Quyết định và đánh đổi

Dùng khi thứ tự quy trình phải ổn định nhưng một vài bước thay đổi theo loại. Nếu các bước cần hoán đổi runtime hoặc nhiều tổ hợp, Strategy/composition linh hoạt hơn. Tránh hook quá nhiều và không gọi phương thức có thể override trong constructor; phân biệt hook tùy chọn với bước bắt buộc.

## So sánh với pattern gần

Strategy composition thay thuật toán lúc chạy; Template Method cố định thứ tự bằng kế thừa.

## Mẹo áp dụng trong PHP

Giữ skeleton nhỏ, tránh override từ constructor, ghi rõ hook bắt buộc/tùy chọn.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — TemplateMethod](https://refactoring.guru/design-patterns/template-method).
