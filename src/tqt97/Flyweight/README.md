# 🧩 Flyweight

> **Nhóm GoF:** Structural · **GoF Intent:** Dùng chia sẻ để hỗ trợ hiệu quả số lượng lớn object nhỏ, riêng lẻ (fine-grained).

**Nói đơn giản:** Khi có rất nhiều object giống nhau ở phần lớn dữ liệu, chỉ lưu phần chung một lần; mỗi lần dùng thì truyền vào phần riêng của object đó.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** `Flyweight` giữ state chung, ổn định; thông tin riêng của từng lần dùng được truyền từ bên ngoài. Factory tra theo key để trả lại flyweight đã có thay vì tạo trùng.

### Trước khi dùng pattern

Cách trực tiếp là mỗi context giữ bản sao của mọi thuộc tính, kể cả dữ liệu giống nhau ở hàng nghìn object. Flyweight chia sẻ phần trùng lặp và yêu cầu truyền dữ liệu riêng theo context khi thao tác.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Flyweight` | Giữ intrinsic state dùng chung giữa nhiều context; phần này nên bất biến. |
| `FlyweightFactory` | Tra cứu/tạo instance theo key để tránh tạo bản sao trùng. |
| `Context` | Giữ extrinsic state riêng và truyền nó khi gọi thao tác. |
| Client | Chia sẻ flyweight khi số lượng object/state lặp đủ lớn để giảm chi phí. |

```mermaid
flowchart LR
    Context["Context: extrinsic state"] --> Factory["Flyweight factory"]
    Factory --> Shared["Shared Flyweight"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Client yêu cầu object dùng chung bằng một key mô tả phần state chung.
2. Factory trả instance đã có, hoặc tạo và lưu instance nếu đây là lần đầu.
3. Khi sử dụng, client truyền thêm dữ liệu riêng của object đó thay vì lưu dữ liệu ấy trong flyweight.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Hàng triệu cây trong bản đồ chia sẻ dữ liệu loài như texture/màu; mỗi vị trí giữ tọa độ, tuổi và trạng thái riêng bên ngoài flyweight.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Profiling cho thấy số lượng lớn object nhỏ với state lặp đang gây áp lực bộ nhớ. | Số object ít hoặc bộ nhớ không phải vấn đề đã đo được. |
| Có thể tách state dùng chung (intrinsic) khỏi dữ liệu riêng từng context (extrinsic). | State dùng chung mutable, key thiếu field ảnh hưởng hành vi, hoặc việc truyền extrinsic state làm code phức tạp hơn lợi ích. |



### Mapping theo mã nguồn

Conceptual: `FlyweightFactory` tra cứu/tái sử dụng object theo intrinsic state. Practical: `CatVariation` giữ giống/màu/hoa văn dùng chung; `Cat` giữ tên/tuổi/chủ nuôi; `CatDataBase` tìm hoặc tạo variation bằng key.

## Quyết định và đánh đổi

Chỉ áp dụng sau khi đo thấy nhiều object lặp intrinsic state gây áp lực bộ nhớ. Tách rõ intrinsic (dùng chung, nên bất biến) và extrinsic (theo từng context, truyền khi gọi). Key phải bao gồm toàn bộ trường ảnh hưởng đến hành vi; nếu thiếu, hai cấu hình khác nhau có thể bị gộp sai.

## 🔍 So sánh với pattern gần

| Pattern | Cách quản lý object | Chọn khi |
| --- | --- | --- |
| Flyweight | Chia sẻ object theo intrinsic-state key; extrinsic state truyền riêng. | Nhiều object nhỏ lặp state và cần giảm chi phí bộ nhớ. |
| Singleton | Chỉ cho phép một instance trong scope được định nghĩa. | Một service/tài nguyên cần đúng một instance, không phải nhiều biến thể chia sẻ một phần state. |
| Object Pool | Cho mượn rồi thu hồi các object có thể tái sử dụng. | Khởi tạo object tốn kém và object không thể được chia sẻ đồng thời an toàn. |

## 💡 Mẹo áp dụng trong PHP

Ưu tiên immutable, định nghĩa key/lifetime/eviction và đo memory thực tế.


## ✅ Tự kiểm tra

1. Profiling có xác nhận nhiều object trùng state đang gây tốn bộ nhớ không?
2. Trường nào là intrinsic dùng chung, trường nào là extrinsic thuộc từng context?
3. Key có bao gồm mọi intrinsic field và lifetime/cache eviction có được quy định không?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 195 (Flyweight Intent).
- [Refactoring.Guru — Flyweight](https://refactoring.guru/design-patterns/flyweight).
