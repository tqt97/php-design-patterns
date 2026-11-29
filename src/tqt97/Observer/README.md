# 🔄 Observer

> **Nhóm GoF:** Behavioral · **GoF Intent:** Định nghĩa quan hệ phụ thuộc một-nhiều để khi một object đổi state, mọi object phụ thuộc được tự động thông báo và cập nhật.

**Nói đơn giản:** Ai quan tâm tới một thay đổi thì đăng ký trước; khi thay đổi xảy ra, bên phát thông báo cho những người đã đăng ký mà không cần gọi tên từng lớp cụ thể.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Publisher quản lý danh sách đăng ký và phát thông báo; mỗi `Observer` tự quyết định cách phản ứng. Publisher không cần biết chi tiết xử lý của từng observer.

### Trước khi dùng pattern

Cách trực tiếp là repository gọi cứng logger, email và từng consumer sau mỗi thay đổi. Observer tách subscriber khỏi nguồn, nhưng cần quy định thứ tự, lỗi và vòng đời đăng ký.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Subject`/publisher | Giữ state/sự kiện và quản lý danh sách đăng ký. |
| `Observer` | Định nghĩa contract nhận notification. |
| `ConcreteObserver` | Thực hiện phản ứng riêng khi được thông báo. |
| Quan hệ | Một thay đổi ở subject có thể báo cho nhiều observer mà không gọi trực tiếp từng class concrete. |

```mermaid
flowchart LR
    Publisher["Publisher / Subject"] --> Notify["notify()"]
    Notify --> Observer["Observers"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Observer đăng ký quan tâm tới publisher và hủy đăng ký khi không còn cần nhận tin.
2. Khi có thay đổi, publisher phát notification tới các observer đang đăng ký.
3. Mỗi observer tự xử lý thông báo; việc xử lý có thể đồng bộ hoặc được đưa vào queue tùy thiết kế.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Khi order được xác nhận, publisher phát `OrderConfirmed`; inventory cập nhật tồn kho và notification gửi email qua các subscriber riêng.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Một thay đổi cần tự động thông báo cho nhiều consumer; publisher không nên phụ thuộc trực tiếp vào từng consumer. | Chỉ có một nơi nhận hoặc publisher cần gọi một service bắt buộc theo thứ tự giao dịch. |
| Subscriber có thể phản ứng độc lập và vòng đời đăng ký rõ ràng. | Cần delivery bền vững, retry hoặc transaction nhất quán nhưng chỉ dùng observer in-process đồng bộ. |



### Mapping theo mã nguồn

Conceptual: `Subject` quản lý subscription/thông báo; `ConcreteObserverA/B` phản ứng khi state/event đổi. Practical: `UserRepository` phát event qua `SplSubject`; `Logger` và `OnboardingNotification` là observer.

## Quyết định và đánh đổi

Dùng Observer khi nguồn không nên biết danh sách consumer. Tránh phụ thuộc thứ tự ngầm hoặc subscriber có side effect khó dự đoán; xác định unsubscribe và xử lý exception. Nếu sự kiện phải bền vững hoặc giao dịch nhất quán với database, in-process observer không thay thế transactional outbox/message broker.

## 🔍 So sánh với pattern gần

| Pattern | Ai quyết định việc tiếp theo? | Chọn khi |
| --- | --- | --- |
| Observer | Mỗi subscriber tự phản ứng với notification. | Một thay đổi cần báo cho nhiều observer độc lập. |
| Mediator | Mediator điều phối colleague nào phản ứng và theo quy tắc nào. | Tương tác nhiều-nhiều giữa component cần được quản lý tập trung. |
| Message broker | Hạ tầng quản lý delivery/persistence/retry theo cấu hình. | Cần giao nhận bền vững hoặc qua process; Observer in-process không đủ. |

## 💡 Mẹo áp dụng trong PHP

Quản lý unsubscribe, lỗi subscriber, vòng lặp; dùng outbox khi cần bền vững.


## ✅ Tự kiểm tra

1. Có quan hệ một-nhiều thực sự cần tự động thông báo khi subject đổi state không?
2. Observer nhận state mới hay chỉ tín hiệu để tự truy vấn; contract có đủ dữ liệu và không lộ nội bộ không?
3. Unsubscribe, thứ tự, exception và delivery đồng bộ/bền vững được quy định ra sao?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 293 (Observer Intent).
- [Refactoring.Guru — Observer](https://refactoring.guru/design-patterns/observer).
