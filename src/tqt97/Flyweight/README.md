# Flyweight

> **Nhóm GoF:** Structural · **Ý định:** Chia sẻ state nội tại giống nhau, truyền state riêng theo từng lần dùng.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Flyweight chứa intrinsic state dùng chung; factory cache theo key; extrinsic state được truyền riêng từ context.

### Trước khi dùng pattern

Cách trực tiếp là mỗi context giữ bản sao của mọi thuộc tính, kể cả dữ liệu giống nhau ở hàng nghìn object. Flyweight chia sẻ phần trùng lặp và yêu cầu truyền dữ liệu riêng theo context khi thao tác.

## Cấu trúc và vai trò

- Flyweight chứa intrinsic state dùng chung
- factory cache theo key
- extrinsic state được truyền riêng từ context.

```mermaid
flowchart LR
    Context["Context: extrinsic state"] --> Factory["Flyweight factory"]
    Factory --> Shared["Shared Flyweight"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client yêu cầu flyweight theo key → factory tái sử dụng instance → context truyền state ngoài khi gọi.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Hàng triệu cây trong bản đồ chia sẻ dữ liệu loài như texture/màu; mỗi vị trí giữ tọa độ, tuổi và trạng thái riêng bên ngoài flyweight.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Glyph, tile, metadata lặp với số lượng rất lớn.

## Khi không nên dùng và đánh đổi

Số lượng nhỏ, không tách được intrinsic/extrinsic state, hoặc state dùng chung mutable.



### Mapping theo mã nguồn

Conceptual: `FlyweightFactory` tra cứu/tái sử dụng object theo intrinsic state. Practical: `CatVariation` giữ giống/màu/hoa văn dùng chung; `Cat` giữ tên/tuổi/chủ nuôi; `CatDataBase` tìm hoặc tạo variation bằng key.

## Quyết định và đánh đổi

Chỉ áp dụng sau khi đo thấy nhiều object lặp intrinsic state gây áp lực bộ nhớ. Tách rõ intrinsic (dùng chung, nên bất biến) và extrinsic (theo từng context, truyền khi gọi). Key phải bao gồm toàn bộ trường ảnh hưởng đến hành vi; nếu thiếu, hai cấu hình khác nhau có thể bị gộp sai.

## So sánh với pattern gần

Singleton giới hạn instance toàn cục; Object Pool cho mượn object mutable; Flyweight chia sẻ theo key.

## Mẹo áp dụng trong PHP

Ưu tiên immutable, định nghĩa key/lifetime/eviction và đo memory thực tế.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Flyweight](https://refactoring.guru/design-patterns/flyweight).
