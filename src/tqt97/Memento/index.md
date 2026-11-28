# Memento

> **Nhóm GoF:** Behavioral · **Ý định:** Lưu snapshot để originator có thể khôi phục trạng thái mà vẫn giữ encapsulation.

## Bài toán và mô hình tư duy

**Mô hình tư duy:** Originator sở hữu state và snapshot; Caretaker lưu Memento nhưng không đọc nội dung; restore do originator thực hiện.

### Trước khi dùng pattern

Cách trực tiếp là cho caretaker đọc và ghi mọi field của originator để sao lưu, làm lộ invariant nội bộ. Memento để originator tạo snapshot và chỉ cung cấp caretaker API quản lý lịch sử.

## Cấu trúc và vai trò

- Originator sở hữu state và snapshot
- Caretaker lưu Memento nhưng không đọc nội dung
- restore do originator thực hiện.

```mermaid
flowchart LR
    Originator["Originator"] --> Memento["Memento snapshot"]
    Memento --> Caretaker["Caretaker history"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## Luồng hoạt động

Originator tạo snapshot → caretaker lưu → khi cần, trả snapshot để originator khôi phục.

## Ví dụ trong repository

### Mô hình hóa bằng tình huống

Editor lưu snapshot nội dung trước thao tác lớn; undo gửi snapshot về editor để khôi phục, trong khi history không sửa trực tiếp nội dung snapshot.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## Khi nên dùng

Undo editor, draft, checkpoint hoặc snapshot cấu hình.

## Khi không nên dùng và đánh đổi

Cần audit/event log bền vững; state quá lớn/nhạy cảm hoặc schema hay đổi.



### Mapping theo mã nguồn

Conceptual: `Originator` tự tạo/khôi phục snapshot; `Caretaker` lưu `Memento` và chỉ dùng metadata qua contract của mình. Practical: `TextDocument` tạo `ConcreteDocumentMemento`; `DocumentHistory` giữ interface metadata, còn contract restore được tách riêng. PHP interface thể hiện ranh giới API nhưng không phải cơ chế bảo mật.

## Quyết định và đánh đổi

Dùng Memento khi cần undo/version mà không cho caretaker sửa nội bộ object. Cân nhắc kích thước snapshot, giới hạn lịch sử, dữ liệu nhạy cảm và schema khi lưu lâu dài. Với state lớn, delta/event log có thể tiết kiệm hơn nhưng cần logic replay và migration.

## So sánh với pattern gần

Command lưu hành động; Memento lưu trạng thái; có thể phối hợp cả hai.

## Mẹo áp dụng trong PHP

Quy định deep copy, giới hạn history, bảo vệ dữ liệu và version snapshot.


## Tự kiểm tra

1. Phần nào của yêu cầu có khả năng thay đổi?
2. Client còn phụ thuộc vào chi tiết cụ thể nào?
3. Ai sở hữu lựa chọn, trạng thái và vòng đời? Điều gì xảy ra khi lỗi hoặc không có implementation phù hợp?
4. Một giải pháp đơn giản hơn có đáp ứng được nhu cầu hiện tại không?

## Tài liệu tham khảo

- Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides, *Design Patterns: Elements of Reusable Object-Oriented Software*.
- [Refactoring.Guru — Memento](https://refactoring.guru/design-patterns/memento).
