# Template tài liệu lý thuyết Design Pattern

Mỗi `src/tqt97/<Pattern>/README.md` dùng chung cấu trúc dưới đây để người mới có thể hiểu bài toán trước khi gặp tên participant, sau đó đối chiếu pattern một cách chính xác:

1. **Tóm tắt:** nhóm GoF và Intent được dịch sát nghĩa; ngay sau đó có một câu “Nói đơn giản” diễn giải Intent bằng tình huống cụ thể, không thay thế định nghĩa GoF.
2. **Bài toán:** nêu nhu cầu cụ thể, cách làm trực tiếp trước pattern và dấu hiệu cách làm đó bắt đầu gây chi phí. Giải thích bằng ngôn ngữ dễ hình dung trước khi dùng tên participant.
3. **Cấu trúc và vai trò:** trách nhiệm từng participant, giải nghĩa thuật ngữ khi xuất hiện lần đầu và sơ đồ class/flow phù hợp.
4. **Luồng hoạt động:** trình bày theo các bước có chủ thể rõ ràng; nói ai gọi ai, quyết định được đưa ra ở đâu, dữ liệu/kết quả đi theo hướng nào và trường hợp lỗi/fallback nếu đáng kể.
5. **Mô hình hóa:** một tình huống cụ thể, gắn tên participant với vai trò trong pattern.
6. **Ví dụ repository:** liên kết Conceptual/Practical nếu có; mapping participant với class thật và giới hạn mô phỏng.
7. **Khi dùng/không dùng:** dấu hiệu áp dụng, tiêu chí loại trừ, đánh đổi, rủi ro và chi phí bảo trì.
8. **So sánh:** các pattern gần nhất và tiêu chí phân biệt.
9. **PHP:** hướng triển khai, composition/DI, lỗi thường gặp và mẹo kiểm thử.
10. **Tự kiểm tra và tham khảo.**

Nội dung phải giải thích cơ chế và ranh giới áp dụng riêng của pattern, không điền mục bằng mô tả chung chung. Mỗi trang cần có phần “Nói đơn giản” gắn với chính bài toán, phần “Trước khi dùng pattern”, mapping class thực tế, và tiêu chí chọn giữa pattern với giải pháp đơn giản hơn hoặc pattern lân cận. Tránh mở đầu bằng chuỗi tên class/thuật ngữ chưa được giải nghĩa; sau phần giải thích dễ hiểu mới nối lại với participant GoF. Viết luồng theo các bước đánh số thay cho một câu toàn mũi tên. Chỉnh sơ đồ theo luồng thực tế; nếu sơ đồ không làm rõ được quan hệ thì thay bằng sơ đồ khác hoặc giải thích bằng chữ. Phân biệt pattern kinh điển với lựa chọn cụ thể của ví dụ trong repository; ghi rõ ví dụ mô phỏng và các giới hạn bảo mật/production.
