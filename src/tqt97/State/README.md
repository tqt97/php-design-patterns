# 🔄 State

> **Nhóm GoF:** Behavioral · **GoF Intent:** Cho phép object thay đổi hành vi khi state nội bộ thay đổi, khiến object có vẻ như đã đổi class.

**Nói đơn giản:** Cùng một yêu cầu có thể hợp lệ ở trạng thái này nhưng bị từ chối ở trạng thái khác; mỗi trạng thái giữ quy tắc và bước chuyển phù hợp.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** `Context` chuyển thao tác tới state hiện tại. State xác định thao tác được phép và có thể yêu cầu chuyển sang state kế tiếp; vì vậy hành vi thay đổi cùng vòng đời object.

### Trước khi dùng pattern

Cách trực tiếp là nhiều method dùng chuỗi `if/switch` trên status và dễ cho phép transition không hợp lệ. State gom hành vi theo trạng thái, còn transition cần được mô hình hóa và kiểm soát.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Context` | Giữ state hiện tại và ủy quyền các thao tác phụ thuộc state. |
| `State` | Định nghĩa contract hành vi theo state. |
| `ConcreteState` | Hiện thực hành vi và/hoặc transition hợp lệ của state cụ thể. |
| Transition owner | Có thể là state hoặc context; chọn một cách nhất quán để tránh luật rải rác. |

```mermaid
flowchart LR
    Context["Context"] --> State["Current State"]
    State --> Next["Behavior / next State"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client gửi thao tác tới Context; Context chuyển thao tác cho state hiện tại.
2. State áp dụng quy tắc của trạng thái đó: xử lý, từ chối hoặc yêu cầu chuyển trạng thái.
3. Các thao tác sau được xử lý theo state mới nên hành vi của cùng Context thay đổi.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Order chuyển từ `Pending` sang `Paid` hoặc `Cancelled`; mỗi state quy định thao tác hợp lệ, ví dụ không thể thanh toán order đã hủy.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Hành vi/thao tác hợp lệ thay đổi theo state và các điều kiện `if/switch` lặp ở nhiều method. | Chỉ có một vài nhánh đơn giản hoặc state chỉ là dữ liệu hiển thị. |
| Có transition rõ ràng, trạng thái cuối và event bị từ chối. | Số state × event tăng nhanh mà không có lợi ích phân tách; state object chỉ bọc một switch duy nhất. |



### Mapping theo mã nguồn

Conceptual: `Context` giữ `State`; state object xử lý hành vi và có thể chuyển sang state kế tiếp. Practical: `Order` ủy quyền cho `PendingPaymentState`, `PaidState`, `ShippedState` theo vòng đời đơn hàng.

## Quyết định và đánh đổi

Dùng State khi các thao tác hợp lệ thay đổi theo lifecycle và các nhánh điều kiện ngày càng khó kiểm soát. Lập bảng state × event trước khi code; nêu rõ transition, trạng thái cuối và event lặp. Nếu state được lưu DB, bảo vệ chuyển trạng thái bằng transaction/optimistic locking và kiểm tra quyền ở service layer.

## 🔍 So sánh với pattern gần

| Pattern | Ai quyết định biến thể? | Chọn khi |
| --- | --- | --- |
| State | Hành vi phụ thuộc state nội bộ; transition thuộc lifecycle. | Object đổi hành vi theo trạng thái và có luật chuyển bước. |
| Strategy | Client/configuration chọn thuật toán thay thế. | Cần hoán đổi thuật toán cùng mục đích. |
| Template Method | Lớp con thay một số bước trong workflow cố định. | Thứ tự thuật toán ổn định, biến thể được định nghĩa bằng inheritance. |

## 💡 Mẹo áp dụng trong PHP

Liệt kê state/event/transition, xử lý idempotency, persistence và cạnh tranh cập nhật.


## ✅ Tự kiểm tra

1. Hành vi nào thật sự đổi theo state, ngoài việc chỉ đổi một giá trị status?
2. Mỗi state cho phép/từ chối event nào, và transition nào là hợp lệ?
3. Nếu state lưu DB hoặc nhiều request cập nhật đồng thời, transition được kiểm tra nguyên tử thế nào?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 305 (State Intent).
- [Refactoring.Guru — State](https://refactoring.guru/design-patterns/state).
