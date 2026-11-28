# Template tài liệu lý thuyết Design Pattern

Mỗi `src/tqt97/<Pattern>/README.md` dùng chung cấu trúc dưới đây để người đọc có thể học từng pattern và đối chiếu giữa các pattern:

1. **Tóm tắt:** nhóm GoF, ý định và mô hình tư duy trong một câu.
2. **Vấn đề:** bối cảnh cụ thể, cách làm trực tiếp trước pattern và dấu hiệu nó bắt đầu gây chi phí.
3. **Cấu trúc và vai trò:** trách nhiệm từng participant cùng sơ đồ class/flow phù hợp.
4. **Luồng hoạt động:** trình tự lời gọi, nơi chọn biến thể, dữ liệu, kết quả và lỗi.
5. **Mô hình hóa:** một tình huống cụ thể, gắn tên participant với vai trò trong pattern.
6. **Ví dụ repository:** liên kết Conceptual/Practical nếu có; mapping participant với class thật và giới hạn mô phỏng.
7. **Khi dùng/không dùng:** dấu hiệu áp dụng, tiêu chí loại trừ, đánh đổi, rủi ro và chi phí bảo trì.
8. **So sánh:** các pattern gần nhất và tiêu chí phân biệt.
9. **PHP:** hướng triển khai, composition/DI, lỗi thường gặp và mẹo kiểm thử.
10. **Tự kiểm tra và tham khảo.**

Nội dung phải giải thích cơ chế và ranh giới áp dụng riêng của pattern, không điền mục bằng mô tả chung chung. Mỗi trang cần có phần “Trước khi dùng pattern”, mapping class thực tế, và tiêu chí chọn giữa pattern với giải pháp đơn giản hơn hoặc pattern lân cận. Chỉnh sơ đồ theo luồng thực tế; nếu sơ đồ không làm rõ được quan hệ thì thay bằng sơ đồ khác hoặc giải thích bằng chữ. Phân biệt pattern kinh điển với lựa chọn cụ thể của ví dụ trong repository; ghi rõ ví dụ mô phỏng và các giới hạn bảo mật/production.
