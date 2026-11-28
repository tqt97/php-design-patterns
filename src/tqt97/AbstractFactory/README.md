# Abstract Factory

> **Nhóm GoF:** Creational · **Ý định:** Tạo một họ sản phẩm tương thích qua một factory abstraction.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** AbstractFactory khai báo phép tạo nhiều Product; ConcreteFactory tạo cả họ tương thích; Client dùng các Product qua interface.

### Trước khi dùng pattern

Cách trực tiếp là để client tự gọi constructor của từng widget, dễ trộn Button của Windows với Dialog của macOS. Factory gom quyết định theo họ và bảo đảm client chỉ nhận các contract tương thích.

## Cấu trúc và vai trò

- AbstractFactory khai báo phép tạo nhiều Product
- ConcreteFactory tạo cả họ tương thích
- Client dùng các Product qua interface.

```mermaid
flowchart LR
    Client["Client"] --> Factory["AbstractFactory"]
    Factory --> Products["Products cùng họ"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Client chọn một ConcreteFactory → tạo nhiều product cùng họ → phối hợp chúng qua abstract interfaces.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Ví dụ UI đa nền tảng: `WindowsFactory` tạo `WindowsButton` và `WindowsDialog`, còn `MacFactory` tạo bộ tương ứng; màn hình chỉ nhận `Button`/`Dialog` abstraction.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

UI kit theo OS, driver theo môi trường; các sản phẩm trong cùng họ cần phối hợp.

## Khi không nên dùng và đánh đổi

Không có nhiều họ hoặc các sản phẩm độc lập; thêm một loại product đòi cập nhật mọi factory.



### Mapping theo mã nguồn

Conceptual: `AbstractFactory` khai báo `createProductA/B`; `ConcreteFactory1/2` tạo các cặp sản phẩm; client chỉ biết `AbstractProductA/B`. Practical: `TemplateFactory` tạo `TitleTemplate` và `PageTemplate`; các template page giữ renderer tương ứng.

## Quyết định và đánh đổi

Chọn mẫu này khi tính đúng đắn phụ thuộc vào việc các sản phẩm được tạo cùng một biến thể. Nếu chỉ có một product cần thay thế, Factory Method thường nhẹ hơn. Khi thêm loại product mới, mọi factory phải được cập nhật; hãy cân nhắc chi phí đó so với lợi ích ngăn trộn các họ sản phẩm.

## So sánh với pattern gần

Factory Method thường tạo một product; Abstract Factory tạo cả họ sản phẩm.

## Mẹo áp dụng trong PHP

Chọn factory một lần ở composition root, truyền cùng instance để tránh trộn họ.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — AbstractFactory](https://refactoring.guru/design-patterns/abstract-factory).
