# MyWatch - Website Thương Mại Điện Tử Đồng Hồ (WooCommerce)

## MyWatch là một nền tảng thương mại điện tử chuyên nghiệp cung cấp các sản phẩm đồng hồ, được tối ưu hóa giao diện (UI/UX) và quy trình mua hàng dành riêng cho thị trường Việt Nam. Dự án được phát triển trên nền tảng WordPress và WooCommerce, tích hợp tính năng thanh toán tự động qua mã QR và quy trình thanh toán bản địa hóa.

## 🚀 Các Tính Năng Nổi Bật

- **Tích Hợp Thanh Toán VietQR Tự Động:** Tích hợp cổng thanh toán VietQR (`wc-gateway-vietqr.php`), tự động tạo mã QR động kèm thông tin số tiền và nội dung chuyển khoản khi khách hàng đặt hàng, giúp tối ưu hóa tỷ lệ hoàn tất thanh toán.
- **Tối Ưu Quy Trình Thanh Toán (Checkout Flow):** Tùy biến trang checkout của WooCommerce với bộ chọn địa chỉ phân cấp 3 cấp (Tỉnh/Thành phố -> Quận/Huyện -> Phường/Xã) chuẩn Việt Nam, giúp giảm thiểu tỷ lệ hủy giỏ hàng.
- **Tùy Biến Giao Diện Chuyên Sâu (Flatsome Child Theme):** Xây dựng các hook tùy biến riêng, định dạng CSS và các khối nội dung khuyến mãi thông qua **Flatsome Child Theme** mà không làm ảnh hưởng đến mã nguồn giao diện gốc.
- **Tăng Tương Tác Người Dùng:** Tích hợp hệ thống bình luận Facebook (Facebook Comments Widget), các nút liên hệ nhanh và thuật toán gợi ý bài viết liên quan thông minh nhằm tăng thời gian khách hàng ở lại trang.
- **Tối Ưu SEO & Hiệu Năng:** Cấu trúc thẻ HTML semantic chuẩn, tối ưu hóa kích thước stylesheet và cấu hình đầy đủ Yoast SEO để nâng cao thứ hạng hiển thị trên công cụ tìm kiếm.

---

## 🛠️ Công Nghệ Sử Dụng

- **Backend:** PHP, WordPress Core
- **E-commerce:** WooCommerce
- **Frontend:** Flatsome Theme, Flatsome Child Theme, HTML5, CSS3, JavaScript
- **Cơ sở dữ liệu:** MySQL
- **APIs & Tích hợp:** VietQR API, Facebook SDK (Comments), Formilla Live Chat

---

## 📂 Cấu Trúc Thư Mục & Các Tệp Tin Tùy Biến Chính

Dự án này chứa toàn bộ mã nguồn của trang web WordPress. Các phần mã nguồn tùy biến và phát triển riêng bao gồm:

- 📄 **[`wp-content/themes/flatsome-child/functions.php`](./wp-content/themes/flatsome-child/functions.php):** Chứa toàn bộ các hàm PHP tùy biến, bộ lọc (filters) và các hành động (actions) của WooCommerce, bài viết liên quan và liên kết Facebook Comments.
- 🎨 **[`wp-content/themes/flatsome-child/style.css`](./wp-content/themes/flatsome-child/style.css):** Chứa định dạng CSS tùy biến cho giao diện bài viết liên quan và các chỉnh sửa responsive.
- 🔌 **[`wp-content/plugins/vietqr/`](./wp-content/plugins/vietqr/):** Plugin cổng thanh toán chuyển khoản ngân hàng bằng mã QR động VietQR.
- 🔌 **[`wp-content/plugins/chowordpress-woocommerce-vietnam-checkout/`](./wp-content/plugins/chowordpress-woocommerce-vietnam-checkout/):** Code xử lý việc chọn Quận/Huyện, Tỉnh/Thành phố khi thanh toán.

---

## ⚙️ Hướng Dẫn Cài Đặt Dưới Local

1. **Clone mã nguồn từ GitHub:**
   ```bash
   git clone https://github.com/minztam/mywatch-ecommerce-store.git
   ```
2. **Cấu hình Cơ sở dữ liệu:**
   - Tạo một cơ sở dữ liệu MySQL mới tên là `my_watch` trên phpMyAdmin hoặc hệ quản trị cơ sở dữ liệu của bạn.
   - Nhập (Import) tệp sao lưu dữ liệu SQL vào cơ sở dữ liệu vừa tạo.
   - Cập nhật thông tin kết nối cơ sở dữ liệu trong tệp `wp-config.php`:
     ```php
     define( 'DB_NAME', 'my_watch' );
     define( 'DB_USER', 'ten_tai_khoan_cua_ban' );
     define( 'DB_PASSWORD', 'mat_khau_cua_ban' );
     define( 'DB_HOST', 'localhost' );
     ```
3. **Cấu hình Web Server:**
   - Sử dụng các phần mềm máy chủ giả lập như XAMPP, Laragon, hoặc LocalWP và trỏ tên miền cục bộ đến thư mục gốc của dự án.
   - Truy cập trang quản trị thông qua địa chỉ: `http://localhost/wp-admin`.

---
