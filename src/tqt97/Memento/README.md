# 🔄 Memento

> **Nhóm GoF:** Behavioral · **GoF Intent:** Không vi phạm encapsulation, chụp và đưa state nội bộ của object ra ngoài để sau này object có thể được khôi phục về state đó.

**Nói đơn giản:** Lưu một “ảnh chụp” trạng thái do chính object tạo ra; sau này đưa ảnh đó lại để object tự khôi phục, thay vì bên ngoài sửa từng field.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** `Originator` tạo và đọc lại `Memento`; `Caretaker` chỉ giữ snapshot và quản lý lịch sử, không cần biết bên trong snapshot có gì.

### Trước khi dùng pattern

Cách trực tiếp là cho caretaker đọc và ghi mọi field của originator để sao lưu, làm lộ invariant nội bộ. Memento để originator tạo snapshot và chỉ cung cấp caretaker API quản lý lịch sử.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Originator` | Sở hữu state, tạo `Memento` và tự khôi phục từ memento. |
| `Memento` | Lưu snapshot nhưng không cho caretaker đọc/sửa state bên trong. |
| `Caretaker` | Giữ/sắp xếp/xóa memento mà không diễn giải snapshot. |

```mermaid
flowchart LR
    Originator["Originator"] --> Memento["Memento snapshot"]
    Memento --> Caretaker["Caretaker history"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Originator tạo một memento chứa snapshot state mà nó có thể khôi phục.
2. Caretaker cất snapshot (thường trong lịch sử), không sửa hay phụ thuộc vào nội dung bên trong.
3. Khi cần undo/restore, caretaker đưa snapshot lại cho originator tự khôi phục state.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Editor lưu snapshot nội dung trước thao tác lớn; undo gửi snapshot về editor để khôi phục, trong khi history không sửa trực tiếp nội dung snapshot.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Cần undo/checkpoint một snapshot và Originator phải kiểm soát cách lưu/khôi phục state riêng. | Cần audit trail hoặc lịch sử sự kiện bền vững có thể phát lại; event log/outbox phù hợp hơn. |
| Caretaker chỉ cần lưu memento opaque, không đọc nội dung. | Snapshot quá lớn, chứa dữ liệu nhạy cảm hoặc schema đổi thường xuyên mà không có giới hạn/versioning. |



### Mapping theo mã nguồn

Conceptual: `Originator` tự tạo/khôi phục snapshot; `Caretaker` lưu `Memento` và chỉ dùng metadata qua contract của mình. Practical: `TextDocument` tạo `ConcreteDocumentMemento`; `DocumentHistory` giữ interface metadata, còn contract restore được tách riêng. PHP interface thể hiện ranh giới API nhưng không phải cơ chế bảo mật.

## Quyết định và đánh đổi

Dùng Memento khi cần undo/version mà không cho caretaker sửa nội bộ object. Cân nhắc kích thước snapshot, giới hạn lịch sử, dữ liệu nhạy cảm và schema khi lưu lâu dài. Với state lớn, delta/event log có thể tiết kiệm hơn nhưng cần logic replay và migration.

## 🔍 So sánh với pattern gần

| Pattern | Lưu lại | Chọn khi |
| --- | --- | --- |
| Memento | Snapshot state nội bộ do Originator tạo. | Cần khôi phục object về trạng thái trước đó mà không lộ state cho Caretaker. |
| Command | Request/hành động cần thực thi. | Cần queue/log/retry hoặc hoàn tác bằng thao tác bù trừ. |
| Event log | Chuỗi sự kiện bền vững. | Cần audit, phát lại state hoặc tích hợp nhiều consumer. |

## 💡 Mẹo áp dụng trong PHP

Quy định deep copy, giới hạn history, bảo vệ dữ liệu và version snapshot.


## ✅ Tự kiểm tra

1. `Originator` có tự tạo và khôi phục snapshot để giữ quyền kiểm soát invariant không?
2. `Caretaker` có thể lưu/khôi phục memento mà không đọc hoặc sửa nội dung không?
3. Kích thước, giới hạn history, dữ liệu nhạy cảm và compatibility của snapshot đã được xử lý chưa?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 283 (Memento Intent).
- [Refactoring.Guru — Memento](https://refactoring.guru/design-patterns/memento).
