# Tree Green Coffee - Website Đặt Đồ Uống Và Quản Lý Quán Cà Phê

Tree Green Coffee là website bán cà phê, trà, đồ uống và món tráng miệng được xây dựng bằng PHP và MySQL. Sản phẩm tập trung vào trải nghiệm đặt hàng trực tuyến cho khách hàng, đồng thời cung cấp hệ thống quản trị giúp chủ quán hoặc nhân viên quản lý sản phẩm, đơn hàng, doanh thu và người dùng.

Website phù hợp với mô hình quán cà phê vừa và nhỏ, đồ án môn học, hoặc demo hệ thống thương mại điện tử có giỏ hàng, thanh toán, mã giảm giá và phân quyền người dùng.

## Mục Lục

- [Tổng Quan Sản Phẩm](#tổng-quan-sản-phẩm)
- [Đối Tượng Sử Dụng](#đối-tượng-sử-dụng)
- [Tính Năng Chính](#tính-năng-chính)
- [Hệ Thống Quản Trị](#hệ-thống-quản-trị)
- [Công Nghệ Sử Dụng](#công-nghệ-sử-dụng)
- [Cấu Trúc Thư Mục](#cấu-trúc-thư-mục)
- [Yêu Cầu Hệ Thống](#yêu-cầu-hệ-thống)
- [Hướng Dẫn Cài Đặt](#hướng-dẫn-cài-đặt)
- [Cấu Hình Database](#cấu-hình-database)
- [Tài Khoản Demo](#tài-khoản-demo)
- [Hướng Dẫn Sử Dụng](#hướng-dẫn-sử-dụng)
- [Phân Quyền Người Dùng](#phân-quyền-người-dùng)
- [Quy Trình Đặt Hàng](#quy-trình-đặt-hàng)
- [Ghi Chú Bảo Mật](#ghi-chú-bảo-mật)
- [Hướng Phát Triển](#hướng-phát-triển)
- [Tác Giả](#tác-giả)

## Tổng Quan Sản Phẩm

Tree Green Coffee mô phỏng một website đặt hàng cho quán cà phê với giao diện hiện đại, màu sắc ấm áp, tập trung vào hình ảnh sản phẩm và thao tác mua hàng nhanh. Khách hàng có thể xem menu, lọc sản phẩm theo danh mục, thêm vào giỏ hàng, áp dụng mã giảm giá, điền thông tin giao hàng và chọn phương thức thanh toán.

Bên cạnh đó, hệ thống có khu vực quản trị riêng để admin và nhân viên theo dõi tình hình kinh doanh, xử lý đơn hàng, quản lý sản phẩm và xem doanh thu.

## Đối Tượng Sử Dụng

### Khách Hàng

- Xem thông tin thương hiệu Tree Green Coffee.
- Duyệt menu đồ uống và món tráng miệng.
- Thêm sản phẩm vào giỏ hàng.
- Cập nhật số lượng sản phẩm trong giỏ hàng.
- Áp dụng mã giảm giá khi thanh toán.
- Đặt hàng với thông tin giao hàng.
- Thanh toán bằng COD hoặc chuyển khoản qua QR.
- Xem lịch sử đơn hàng sau khi đăng nhập.
- Quản lý thông tin cá nhân.

### Nhân Viên

- Đăng nhập vào hệ thống quản trị.
- Xem danh sách đơn hàng.
- Cập nhật trạng thái đơn hàng.
- Theo dõi thông tin khách hàng và giá trị đơn hàng.

### Quản Trị Viên

- Quản lý toàn bộ hệ thống.
- Thêm, sửa, xóa sản phẩm.
- Quản lý đơn hàng.
- Quản lý người dùng/nhân sự.
- Xem thống kê tổng quan.
- Theo dõi doanh thu từ các đơn hàng đã hoàn thành.

## Tính Năng Chính

### 1. Trang Chủ Giới Thiệu Thương Hiệu

Trang chủ giới thiệu Tree Green Coffee với phong cách thiết kế hiện đại, nổi bật câu chuyện thương hiệu, chất lượng hạt cà phê, không gian xanh và các sản phẩm bán chạy.

Nội dung nổi bật:

- Hero section giới thiệu thương hiệu.
- Lời dẫn về giá trị sản phẩm.
- Các điểm mạnh như nguồn gốc hữu cơ, rang xay tươi mới.
- Danh sách sản phẩm nổi bật.
- Lời kêu gọi đăng ký thành viên.

### 2. Menu Sản Phẩm

Trang menu hiển thị danh sách sản phẩm từ database. Khách hàng có thể:

- Xem tất cả sản phẩm.
- Lọc sản phẩm theo danh mục.
- Xem tên, mô tả, hình ảnh và giá bán.
- Thêm sản phẩm vào giỏ hàng bằng nút mua nhanh.

Sản phẩm được hiển thị theo dạng lưới, tối ưu cho việc quan sát và lựa chọn nhanh.

### 3. Giỏ Hàng

Giỏ hàng lưu sản phẩm trong session của PHP. Khách hàng có thể:

- Xem danh sách sản phẩm đã chọn.
- Xem số lượng, đơn giá và tổng tiền.
- Điều chỉnh số lượng sản phẩm.
- Xóa sản phẩm khỏi giỏ hàng.
- Chuyển sang bước thanh toán.

### 4. Thanh Toán

Trang thanh toán gồm các thông tin cần thiết để tạo đơn hàng:

- Họ và tên người nhận.
- Số điện thoại.
- Địa chỉ giao hàng.
- Ghi chú thêm cho đơn hàng.
- Phương thức thanh toán.
- Mã giảm giá.
- Tổng tiền trước và sau giảm giá.

Hệ thống hỗ trợ hai phương thức thanh toán:

- COD: thanh toán bằng tiền mặt khi nhận hàng.
- Banking: chuyển khoản ngân hàng bằng QR Code.

### 5. Mã Giảm Giá

Website có chức năng áp dụng coupon khi thanh toán:

- Kiểm tra mã có tồn tại hay không.
- Kiểm tra trạng thái còn hiệu lực.
- Kiểm tra ngày hết hạn.
- Giới hạn mỗi khách hàng hoặc số điện thoại chỉ sử dụng mã một lần.
- Lưu lịch sử sử dụng mã giảm giá.

### 6. Lịch Sử Đơn Hàng

Người dùng đã đăng nhập có thể xem lại các đơn hàng đã đặt. Chức năng này giúp khách hàng theo dõi quá trình mua hàng và kiểm tra thông tin đơn cũ.

### 7. Tài Khoản Người Dùng

Hệ thống hỗ trợ đăng ký và đăng nhập:

- Đăng ký bằng họ tên, email, số điện thoại và mật khẩu.
- Mật khẩu được mã hóa bằng `password_hash`.
- Đăng nhập kiểm tra mật khẩu bằng `password_verify`.
- Lưu thông tin đăng nhập bằng PHP session.
- Hiển thị menu tài khoản theo trạng thái đăng nhập.

### 8. Chế Độ Sáng/Tối

Giao diện có nút chuyển đổi dark mode. Trang web lưu lựa chọn giao diện bằng `localStorage`, giúp người dùng giữ lại chế độ đã chọn trong các lần truy cập sau.

### 9. Đa Ngôn Ngữ

Website có cơ chế ngôn ngữ thông qua `languages.php`. Người dùng có thể chọn:

- Tiếng Việt.
- English.

Lựa chọn ngôn ngữ được lưu trong session.

### 10. Chatbot Giao Diện

Dự án có file `includes/chatbot.php` để tích hợp chatbot vào giao diện người dùng. Đây là điểm mở rộng tốt để hỗ trợ tư vấn món, giải đáp câu hỏi hoặc hướng dẫn đặt hàng.

## Hệ Thống Quản Trị

Khu vực quản trị nằm trong thư mục `admin/`, dành cho admin và nhân viên.

### Dashboard

Trang tổng quan hiển thị các chỉ số chính:

- Tổng số sản phẩm.
- Số đơn hàng mới đang chờ xử lý.
- Tổng doanh thu từ các đơn hàng đã hoàn thành.
- Danh sách sản phẩm mới cập nhật.

### Quản Lý Sản Phẩm

Admin có thể:

- Xem danh sách sản phẩm.
- Thêm sản phẩm mới.
- Sửa thông tin sản phẩm.
- Xóa sản phẩm.
- Quản lý hình ảnh, tên món và giá bán.

### Quản Lý Đơn Hàng

Admin và nhân viên có thể:

- Xem danh sách đơn hàng.
- Xem thông tin khách hàng.
- Xem tổng tiền đơn hàng.
- Cập nhật trạng thái đơn hàng.
- Xem chi tiết đơn hàng.

Các trạng thái đơn hàng gồm:

- Chờ xử lý.
- Đang giao.
- Hoàn thành.
- Đã hủy.

### Quản Lý Doanh Thu

Hệ thống có trang `manage_revenue.php` để theo dõi doanh thu, hỗ trợ admin đánh giá tình hình kinh doanh dựa trên các đơn hàng đã hoàn thành.

### Quản Lý Nhân Sự/Người Dùng

Trang `manage_users.php` dùng để quản lý danh sách tài khoản trong hệ thống, phục vụ việc phân quyền và theo dõi người dùng.

## Công Nghệ Sử Dụng

### Backend

- PHP thuần.
- PDO để kết nối và thao tác MySQL.
- PHP Session để quản lý đăng nhập và giỏ hàng.
- MySQL/MariaDB để lưu trữ dữ liệu.

### Frontend

- HTML5.
- Tailwind CSS CDN.
- JavaScript thuần.
- Google Fonts.
- Material Symbols Rounded.

### Database

Dự án sử dụng MySQL với các nhóm bảng chính:

- `users`: lưu thông tin tài khoản.
- `products`: lưu sản phẩm.
- `categories`: lưu danh mục sản phẩm.
- `orders`: lưu đơn hàng.
- `order_details`: lưu chi tiết đơn hàng.
- `order_items`: bảng chi tiết đơn hàng bổ sung cho trang xem chi tiết đơn.
- `coupons`: lưu mã giảm giá.
- `coupon_history`: lưu lịch sử sử dụng mã giảm giá.

File database mẫu của dự án là:

```text
coffee_db.sql
```

File này có sẵn cấu trúc bảng, dữ liệu sản phẩm mẫu, mã giảm giá mẫu, đơn hàng mẫu và tài khoản demo để chạy thử website ngay sau khi import.

## Cấu Trúc Thư Mục

```text
coffee_app/
|-- admin/
|   |-- add_product.php
|   |-- admin_dashboard.php
|   |-- manage_orders.php
|   |-- manage_products.php
|   |-- manage_revenue.php
|   |-- manage_users.php
|
|-- config/
|   |-- db.php
|
|-- images/
|   |-- about-hero.jpg
|   |-- bac-xiu.jpg
|   |-- cafe-muoi.jpg
|   |-- cafelate.jpg
|   |-- cafesuada.jpg
|   |-- qrcode.jpg
|   |-- ...
|
|-- includes/
|   |-- auth.php
|   |-- chatbot.php
|   |-- footer.php
|   |-- header.php
|
|-- about.php
|-- add_to_cart.php
|-- cart_action.php
|-- checkout.php
|-- index.php
|-- languages.php
|-- login.php
|-- logout.php
|-- menu.php
|-- order_detail.php
|-- order_history.php
|-- order_success.php
|-- payment_qr.php
|-- process_checkout.php
|-- profile.php
|-- register.php
|-- view_cart.php
|-- coffee_db.sql
|-- README.md
```

## Yêu Cầu Hệ Thống

Để chạy dự án trên máy local, cần có:

- PHP 8.0 trở lên.
- MySQL hoặc MariaDB.
- Apache/Nginx hoặc XAMPP, Laragon, WAMP.
- Trình duyệt web hiện đại.
- Kết nối internet để tải Tailwind CSS CDN, Google Fonts và Material Symbols.

Khuyến nghị dùng:

- XAMPP nếu học tập cơ bản.
- Laragon nếu muốn cấu hình nhanh và gọn.

## Hướng Dẫn Cài Đặt

### Bước 1: Tải source code

Clone dự án từ GitHub:

```bash
git clone https://github.com/USERNAME/coffee_app.git
```

Hoặc tải file ZIP về và giải nén.

### Bước 2: Đưa project vào thư mục web server

Nếu dùng XAMPP:

```text
C:/xampp/htdocs/coffee_app
```

Nếu dùng Laragon:

```text
C:/laragon/www/coffee_app
```

### Bước 3: Import database

File database mẫu đã được cung cấp sẵn trong project:

```text
coffee_db.sql
```

Nếu dùng phpMyAdmin:

1. Mở phpMyAdmin.
2. Chọn tab **Import**.
3. Chọn file `coffee_db.sql`.
4. Bấm **Go** để import.

File SQL này đã có lệnh tạo database:

```sql
CREATE DATABASE coffee_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Nếu muốn import bằng dòng lệnh MySQL:

```bash
mysql -u root -p < coffee_db.sql
```

Sau khi import thành công, database `coffee_db` sẽ có đầy đủ bảng và dữ liệu mẫu.

### Bước 4: Cấu hình kết nối database

Mở file:

```text
config/db.php
```

Kiểm tra thông tin kết nối:

```php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "coffee_db";
```

Nếu MySQL của bạn có mật khẩu, hãy thay `$pass` bằng mật khẩu tương ứng.

### Bước 5: Chạy website

Truy cập trên trình duyệt:

```text
http://localhost/coffee_app/
```

## Cấu Hình Database

File cấu hình database nằm tại:

```text
config/db.php
```

Dự án đang sử dụng PDO:

```php
$conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

Nếu đưa source lên GitHub public, nên tạo thêm file:

```text
config/db.example.php
```

Và tránh đưa thông tin database thật lên repository public.

## Tài Khoản Demo

Sau khi import `coffee_db.sql`, có thể đăng nhập bằng các tài khoản mẫu sau:

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Admin | `admin@treegreen.com` | `password` |
| Employee | `employee@treegreen.com` | `password` |
| Customer | `customer@example.com` | `password` |

Mã giảm giá mẫu có sẵn trong database:

| Mã giảm giá | Giá trị giảm |
|---|---:|
| `WELCOME20` | 20.000đ |
| `TREEGREEN50` | 50.000đ |
| `FREESHIP` | 15.000đ |

Các mã này được lưu trong bảng `coupons`. Lịch sử sử dụng mã được lưu trong bảng `coupon_history`.

## Hướng Dẫn Sử Dụng

### Khách Hàng

1. Truy cập trang chủ.
2. Vào trang Menu.
3. Chọn món và thêm vào giỏ hàng.
4. Vào giỏ hàng để kiểm tra sản phẩm.
5. Chuyển sang thanh toán.
6. Điền thông tin nhận hàng.
7. Áp dụng mã giảm giá nếu có.
8. Chọn COD hoặc chuyển khoản QR.
9. Xác nhận đặt hàng.
10. Theo dõi lịch sử đơn hàng nếu đã đăng nhập.

### Admin/Nhân Viên

1. Đăng nhập bằng tài khoản có quyền admin hoặc employee.
2. Vào khu vực quản trị.
3. Theo dõi dashboard.
4. Cập nhật sản phẩm và đơn hàng.
5. Xem doanh thu và quản lý người dùng.

## Phân Quyền Người Dùng

Hệ thống có các vai trò chính:

| Vai trò | Quyền hạn |
|---|---|
| Khách hàng | Xem sản phẩm, đặt hàng, xem lịch sử đơn hàng |
| Employee | Quản lý và cập nhật đơn hàng |
| Admin | Quản lý sản phẩm, đơn hàng, doanh thu, người dùng và dashboard |

Một số trang trong `admin/` yêu cầu người dùng phải đăng nhập và có role phù hợp.

## Quy Trình Đặt Hàng

```text
Xem menu
-> Thêm sản phẩm vào giỏ hàng
-> Kiểm tra giỏ hàng
-> Thanh toán
-> Áp dụng mã giảm giá
-> Tạo đơn hàng
-> Lưu chi tiết đơn hàng
-> Cộng điểm tích lũy nếu đã đăng nhập
-> Chuyển đến trang thành công hoặc QR thanh toán
```

Khi tạo đơn hàng thành công, hệ thống sẽ:

- Lưu thông tin đơn vào bảng `orders`.
- Lưu từng sản phẩm vào bảng `order_details`.
- Trừ giá trị mã giảm giá nếu có.
- Lưu lịch sử dùng coupon.
- Cộng điểm cho người dùng dựa trên tổng tiền.
- Xóa giỏ hàng sau khi đặt hàng.

## Ghi Chú Bảo Mật

Dự án đã có một số điểm bảo mật cơ bản:

- Mật khẩu được băm bằng `password_hash`.
- Đăng nhập kiểm tra bằng `password_verify`.
- Một số truy vấn sử dụng prepared statement.
- Trang admin có kiểm tra session và role.

Cần lưu ý khi đưa lên môi trường thật:

- Không public thông tin database thật.
- Nên đổi QR thanh toán nếu là tài khoản cá nhân.
- Nên thêm CSRF token cho các form quản trị.
- Nên validate dữ liệu đầu vào chặt chẽ hơn.
- Nên thống nhất tất cả truy vấn SQL sang prepared statement.
- Nên cấu hình HTTPS khi deploy.
- Nên giới hạn quyền truy cập file cấu hình.

## Dữ Liệu Và Hình Ảnh

Thư mục `images/` chứa hình ảnh sản phẩm, banner và QR thanh toán. Các ảnh sản phẩm giúp website hiển thị trực quan hơn.

Nếu public repository, cần kiểm tra:

- Ảnh có bản quyền sử dụng hay không.
- `qrcode.jpg` có phải QR thanh toán thật hay không.
- Ảnh có đúng dung lượng hợp lý cho GitHub hay không.

## Đề Xuất File Nên Đưa Lên GitHub

Nên đưa:

- Toàn bộ file `.php` của dự án.
- Thư mục `admin/`.
- Thư mục `includes/`.
- Thư mục `images/` nếu ảnh được phép public.
- Thư mục `config/` nhưng nên cân nhắc tách file cấu hình thật.
- File `README.md`.
- File database export `coffee_db.sql`.
- File `.gitignore`.

Không nên đưa:

- File `.env` nếu có.
- Mật khẩu database thật.
- File log.
- File backup tạm.
- QR thanh toán cá nhân nếu không muốn public.
- Dữ liệu khách hàng thật, số điện thoại thật hoặc địa chỉ thật.

## Gợi Ý .gitignore

```gitignore
.env
*.log
*.tmp
*.bak
.DS_Store
Thumbs.db
vendor/
node_modules/
config/db.local.php
```

## Hướng Phát Triển

Trong tương lai, dự án có thể phát triển thêm:

- Tìm kiếm sản phẩm theo tên.
- Bộ lọc theo giá và danh mục.
- Trang chi tiết sản phẩm.
- Upload ảnh sản phẩm trong admin.
- Quản lý mã giảm giá trong admin.
- Quản lý tồn kho.
- Gửi email xác nhận đơn hàng.
- Tích hợp thanh toán online thực tế.
- API riêng cho mobile app.
- Dashboard biểu đồ doanh thu theo ngày/tháng.
- Responsive mobile menu hoàn chỉnh hơn.
- Nâng cấp bảo mật với CSRF token và middleware phân quyền.

## Trạng Thái Dự Án

Dự án đang ở mức hoàn thiện cho demo/bao cáo:

- Có giao diện người dùng.
- Có giỏ hàng và thanh toán.
- Có đăng nhập/đăng ký.
- Có quản trị sản phẩm và đơn hàng.
- Có thống kê cơ bản.
- Đã có file database mẫu `coffee_db.sql` để import và chạy thử ngay sau khi clone repository.

## Tác Giả

Dự án Tree Green Coffee được phát triển phục vụ mục đích học tập, demo website bán hàng và quản lý quán cà phê.

Nếu sử dụng dự án này cho báo cáo, có thể bổ sung thêm:

- Họ và tên sinh viên.
- Mã số sinh viên.
- Lớp.
- Môn học.
- Giảng viên hướng dẫn.
- Trường/khoa.
