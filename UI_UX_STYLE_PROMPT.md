# Prompt thiết kế UI/UX thống nhất cho Góc Lặng Shop

Thiết kế toàn bộ dự án theo phong cách quán cafe thủ công, cổ điển vừa đủ, ấm áp nhưng sạch sẽ và dễ dùng. Giao diện cần gợi cảm giác một khoảng nghỉ yên giữa thành phố: tinh tế, chậm rãi, có chiều sâu, ưu tiên ảnh sản phẩm thật, ánh sáng tự nhiên, chất liệu giấy, gỗ, gốm và màu cafe. Không dùng giao diện quá màu mè, quá hiện đại kiểu tech dashboard, gradient tím/xanh hoặc các khối trang trí rời rạc.

Font chữ thống nhất 1-2 font cho toàn dự án: `Be Vietnam Pro` cho toàn bộ nội dung, form, bảng, nút và điều hướng; `Playfair Display` cho logo, tiêu đề lớn, tên sản phẩm nổi bật và các headline cần cảm giác cổ điển. Không thêm font thứ ba nếu không có lý do rất rõ. Typography nên thoáng, dễ đọc tiếng Việt, không dùng letter-spacing âm; chữ trong bảng/admin phải gọn và rõ.

Bảng màu chính: nền sáng `#F7F7F6`, chữ chính `#2C3639`, nâu cafe `#A27B5C`, xanh xám `#3F4E4F`, kem `#DCD7C9`, đường viền nâu nhạt `rgba(162,123,92,.22)`. Dùng màu nâu cafe cho CTA chính, xanh/xám đậm cho nút quản trị hoặc hành động phụ, đỏ chỉ dùng cho xóa/lỗi/giảm giá. Các card dùng radius 8px, viền nhẹ, bóng rất mềm; không lồng card trong card.

Ảnh sản phẩm là điểm nhấn quan trọng. Mỗi sản phẩm cần có 2 ảnh chính và 1 ảnh phụ: ảnh chính 1 dùng làm thumbnail/listing, cả 3 ảnh dùng trong trang chi tiết dạng gallery. Ảnh nên vuông, crop gọn, có ánh sáng tự nhiên, nhìn rõ đồ uống/bánh, tránh ảnh quá tối, quá mờ hoặc chỉ mang tính trang trí. Form admin phải có preview ảnh trước khi lưu.

Các giao diện cần thiết kế/giữ đồng nhất UI/UX:
- Trang chủ: hero có ảnh quán/cafe thật, CTA xem thực đơn và đặt chỗ, khu sản phẩm nổi bật, đăng ký theo dõi.
- Trang thực đơn: bộ lọc tìm kiếm + danh mục, grid sản phẩm có ảnh, badge khuyến mãi, giá rõ ràng.
- Trang chi tiết sản phẩm: gallery 3 ảnh, tên/mô tả/giá, tùy chọn size, lượng đường, topping, số lượng, thêm vào giỏ.
- Giỏ hàng và checkout: bảng dễ quét, tổng tiền nổi bật, form địa chỉ/thanh toán/ghi chú rõ ràng.
- Tài khoản người dùng: thông tin cá nhân, thống kê đơn hàng, lịch sử đặt hàng và lịch đặt chỗ.
- Đặt chỗ: form ngắn gọn, ưu tiên nhập nhanh trên mobile, thông báo trạng thái dễ hiểu.
- Admin dashboard: điều hướng nhanh, thống kê tổng quan, bảng quản lý sản phẩm/đơn hàng/đặt chỗ/người dùng/danh mục.
- Admin sản phẩm: thêm/sửa sản phẩm, đủ 3 ảnh, xem trước ảnh, phân loại danh mục, giá, khuyến mãi và phần trăm giảm.
- Demo API: màn kỹ thuật nhưng vẫn dùng cùng font, màu, panel, nút và spacing của toàn dự án.

Nguyên tắc UX: màn đầu tiên luôn là trải nghiệm dùng được, không biến thành landing page dài dòng. Form phải có label rõ, lỗi tiếng Việt có dấu, nút hành động ngắn. Admin ưu tiên thao tác nhanh và bảng dễ đọc; khách hàng ưu tiên cảm giác thư thái, hình ảnh ngon mắt và đường đi mua/đặt chỗ đơn giản. Mobile phải xếp một cột rõ ràng, ảnh không méo, chữ không tràn khỏi nút hoặc bảng.
