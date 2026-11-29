# 🔄 Mediator

> **Nhóm GoF:** Behavioral · **GoF Intent:** Định nghĩa object đóng gói cách một tập object tương tác; giảm liên kết bằng cách ngăn chúng tham chiếu tường minh lẫn nhau và cho phép thay đổi cách tương tác độc lập.

**Nói đơn giản:** Thay vì để nhiều thành phần gọi và cập nhật lẫn nhau, cho chúng báo sự kiện tới một điều phối viên biết quy tắc phối hợp.

## 🧠 Bài toán cần giải quyết

**Cơ chế:** Các `Colleague` gửi thông tin tới `Mediator`; mediator quyết định thành phần nào cần phản ứng. Các colleague không cần nắm tham chiếu trực tiếp tới nhau.

### Trước khi dùng pattern

Cách trực tiếp là component gọi trực tiếp mọi component liên quan, tạo phụ thuộc nhiều-nhiều. Mediator nhận thông báo và điều phối tương tác; cần tránh để nó thành nơi chứa toàn bộ logic.

## 🧩 Cấu trúc và vai trò

| Thành phần | Trách nhiệm |
| --- | --- |
| `Mediator` | Định nghĩa contract điều phối các tương tác. |
| `ConcreteMediator` | Biết các colleague liên quan và điều phối phản ứng theo quy tắc. |
| `Colleague` | Giữ trách nhiệm riêng, báo mediator thay vì tham chiếu trực tiếp colleague khác. |

```mermaid
flowchart LR
    ColleagueA["Colleague A"] --> Mediator["Mediator"]
    Mediator --> ColleagueB["Colleague B / peers"]
```

Sơ đồ là khung khái niệm; đọc code để thấy các lời gọi và quan hệ thực tế.

## 🔁 Luồng hoạt động

1. Một colleague báo cho mediator rằng có sự kiện (ví dụ người dùng đổi lựa chọn).
2. Mediator áp dụng quy tắc phối hợp và thông báo cho colleague cần phản ứng.
3. Các colleague cập nhật phần việc của mình mà không gọi trực tiếp lẫn nhau.

## 🧪 Ví dụ trong repository

### Mô hình hóa bằng tình huống

Trong form đặt chuyến bay, đổi ngày cập nhật giá và kiểm tra chỗ; field báo mediator, mediator điều phối component liên quan thay vì field gọi lẫn nhau.

- [Conceptual](Conceptual/index.php) minh họa cấu trúc cốt lõi.
- [Practical](Practical/index.php) đặt pattern vào ngữ cảnh ứng dụng. Đây là ví dụ học tập; không đồng nghĩa với giải pháp production hoàn chỉnh.

## 🧭 Dấu hiệu áp dụng và nguy cơ over-engineering

| Nên cân nhắc khi | Chưa cần dùng khi |
| --- | --- |
| Nhiều colleague tham chiếu/gọi lẫn nhau để điều phối; muốn gom quy tắc tương tác vào một coordinator. | Chỉ có hai object giao tiếp đơn giản; một lời gọi trực tiếp dễ hiểu hơn. |
| Mediator có phạm vi theo feature/use case và colleague vẫn giữ nghiệp vụ riêng. | Mediator biết mọi chi tiết hoặc chứa mọi business rule, trở thành God Object. |



### Mapping theo mã nguồn

Conceptual: `ConcreteMediator` giữ tham chiếu các component và điều phối tương tác; `BaseComponent` gửi thông báo qua mediator. Practical: `EventDispatcher` tách `UserRepository` khỏi `Logger` và `OnboardingNotification`; đây là biến thể event-dispatcher, không phải mediator UI thuần.

## Quyết định và đánh đổi

Dùng Mediator khi quan hệ nhiều-nhiều khiến component phụ thuộc chéo. Nếu mediator biết mọi chi tiết và chứa mọi rule, nó thành God Object; chia theo use case hoặc domain event. Event async cần xác định thứ tự, lỗi subscriber, retry và tính nhất quán; event đồng bộ trong ví dụ không bảo đảm các thuộc tính đó.

## 🔍 So sánh với pattern gần

| Pattern | Vai trò quan hệ | Chọn khi |
| --- | --- | --- |
| Mediator | Một coordinator điều phối nhiều colleague. | Quy tắc tương tác giữa các thành phần cần tập trung. |
| Observer | Một subject thông báo cho nhiều subscriber khi state đổi. | Nguồn phát không cần quyết định logic tương tác chi tiết giữa subscriber. |
| Facade | Một interface cấp cao đơn giản hóa subsystem cho client. | Chủ yếu cần đơn giản hóa điểm vào, không cần colleague giao tiếp qua mediator. |
| Chain of Responsibility | Request đi qua handler theo thứ tự. | Cần chuyển request tới handler có thể xử lý, không điều phối peer-to-peer. |

## 💡 Mẹo áp dụng trong PHP

Chia mediator theo feature/use case; giữ domain logic ngoài coordinator.


## ✅ Tự kiểm tra

1. Các colleague hiện phụ thuộc trực tiếp vào nhau theo những hướng nào?
2. Mediator đang điều phối giao tiếp hay đã nhận luôn logic nghiệp vụ của các colleague?
3. Event giữa colleague chạy đồng bộ hay bất đồng bộ; ai xử lý thứ tự, exception và vòng đời đăng ký?

## 📚 Tài liệu tham khảo

- Erich Gamma et al., *Design Patterns: Elements of Reusable Object-Oriented Software*, Addison-Wesley, GoF catalog p. 273 (Mediator Intent).
- [Refactoring.Guru — Mediator](https://refactoring.guru/design-patterns/mediator).
