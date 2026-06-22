# Coffee-today
# Tree Green Coffee - Website Dat Do Uong Va Quan Ly Quan Ca Phe

Tree Green Coffee la website ban ca phe, tra, do uong va mon trang mieng duoc xay dung bang PHP va MySQL. San pham tap trung vao trai nghiem dat hang truc tuyen cho khach hang va he thong quan tri don gian cho chu quan/nhan vien quan ly san pham, don hang, doanh thu va nguoi dung.

Website phu hop voi mo hinh quan ca phe vua va nho, do an mon hoc, demo he thong thuong mai dien tu co gio hang, thanh toan, ma giam gia va phan quyen nguoi dung.

## Muc Luc

- [Tong Quan San Pham](#tong-quan-san-pham)
- [Doi Tuong Su Dung](#doi-tuong-su-dung)
- [Tinh Nang Chinh](#tinh-nang-chinh)
- [Cong Nghe Su Dung](#cong-nghe-su-dung)
- [Cau Truc Thu Muc](#cau-truc-thu-muc)
- [Yeu Cau He Thong](#yeu-cau-he-thong)
- [Huong Dan Cai Dat](#huong-dan-cai-dat)
- [Cau Hinh Database](#cau-hinh-database)
- [Huong Dan Su Dung](#huong-dan-su-dung)
- [Phan Quyen Nguoi Dung](#phan-quyen-nguoi-dung)
- [Quy Trinh Dat Hang](#quy-trinh-dat-hang)
- [Ghi Chu Bao Mat](#ghi-chu-bao-mat)
- [Huong Phat Trien](#huong-phat-trien)
- [Tac Gia](#tac-gia)

## Tong Quan San Pham

Tree Green Coffee mo phong mot website dat hang cho quan ca phe voi giao dien hien dai, mau sac am ap, tap trung vao hinh anh san pham va thao tac mua hang nhanh. Khach hang co the xem menu, loc san pham theo danh muc, them vao gio hang, ap dung ma giam gia, dien thong tin giao hang va chon phuong thuc thanh toan.

Ben canh do, he thong co khu vuc quan tri rieng de admin va nhan vien theo doi tinh hinh kinh doanh, xu ly don hang, quan ly san pham va xem doanh thu.

## Doi Tuong Su Dung

### Khach Hang

- Xem thong tin thuong hieu Tree Green Coffee.
- Duyet menu do uong va mon trang mieng.
- Them san pham vao gio hang.
- Cap nhat so luong san pham trong gio hang.
- Ap dung ma giam gia khi thanh toan.
- Dat hang voi thong tin giao hang.
- Thanh toan bang COD hoac chuyen khoan qua QR.
- Xem lich su don hang sau khi dang nhap.
- Quan ly thong tin ca nhan.

### Nhan Vien

- Dang nhap vao he thong quan tri.
- Xem danh sach don hang.
- Cap nhat trang thai don hang.
- Theo doi thong tin khach hang va gia tri don hang.

### Quan Tri Vien

- Quan ly toan bo he thong.
- Them, sua, xoa san pham.
- Quan ly don hang.
- Quan ly nguoi dung/nhan su.
- Xem thong ke tong quan.
- Theo doi doanh thu don hang da hoan thanh.

## Tinh Nang Chinh

### 1. Trang Chu Gioi Thieu Thuong Hieu

Trang chu gioi thieu Tree Green Coffee voi phong cach thiet ke hien dai, noi bat cau chuyen thuong hieu, chat luong hat ca phe, khong gian xanh va cac san pham ban chay.

Noi dung noi bat:

- Hero section gioi thieu thuong hieu.
- Loi dan ve gia tri san pham.
- Cac diem manh nhu nguon goc huu co, rang xay tuoi moi.
- Danh sach san pham noi bat.
- Loi keu goi dang ky thanh vien.

### 2. Menu San Pham

Trang menu hien thi danh sach san pham tu database. Khach hang co the:

- Xem tat ca san pham.
- Loc san pham theo danh muc.
- Xem ten, mo ta, hinh anh va gia ban.
- Them san pham vao gio hang bang nut mua nhanh.

San pham duoc hien thi theo dang luoi, toi uu cho viec quan sat va lua chon nhanh.

### 3. Gio Hang

Gio hang luu san pham trong session cua PHP. Khach hang co the:

- Xem danh sach san pham da chon.
- Xem so luong, don gia va tong tien.
- Dieu chinh so luong san pham.
- Xoa san pham khoi gio hang.
- Chuyen sang buoc thanh toan.

### 4. Thanh Toan

Trang thanh toan gom cac thong tin can thiet de tao don hang:

- Ho va ten nguoi nhan.
- So dien thoai.
- Dia chi giao hang.
- Ghi chu them cho don hang.
- Phuong thuc thanh toan.
- Ma giam gia.
- Tong tien truoc va sau giam gia.

He thong ho tro hai phuong thuc thanh toan:

- COD: thanh toan bang tien mat khi nhan hang.
- Banking: chuyen khoan ngan hang bang QR Code.

### 5. Ma Giam Gia

Website co chuc nang ap dung coupon khi thanh toan:

- Kiem tra ma co ton tai hay khong.
- Kiem tra trang thai con hieu luc.
- Kiem tra ngay het han.
- Gioi han moi khach hang/so dien thoai chi su dung ma mot lan.
- Luu lich su su dung ma giam gia.

### 6. Lich Su Don Hang

Nguoi dung da dang nhap co the xem lai cac don hang da dat. Chuc nang nay giup khach hang theo doi qua trinh mua hang va kiem tra thong tin don cu.

### 7. Tai Khoan Nguoi Dung

He thong ho tro dang ky va dang nhap:

- Dang ky bang ho ten, email, so dien thoai va mat khau.
- Mat khau duoc ma hoa bang `password_hash`.
- Dang nhap kiem tra mat khau bang `password_verify`.
- Luu thong tin dang nhap bang PHP session.
- Hien thi menu tai khoan theo trang thai dang nhap.

### 8. Che Do Sang/Toi

Giao dien co nut chuyen doi dark mode. Trang web luu lua chon giao dien bang `localStorage`, giup nguoi dung giu lai che do da chon trong cac lan truy cap sau.

### 9. Da Ngon Ngu

Website co co che ngon ngu thong qua `languages.php`. Nguoi dung co the chon:

- Tieng Viet.
- English.

Lua chon ngon ngu duoc luu trong session.

### 10. Chatbot Giao Dien

Du an co file `includes/chatbot.php` de tich hop chatbot vao giao dien nguoi dung. Day la diem mo rong tot de ho tro tu van mon, giai dap cau hoi hoac huong dan dat hang.

## He Thong Quan Tri

Khu vuc quan tri nam trong thu muc `admin/`, danh cho admin va nhan vien.

### Dashboard

Trang tong quan hien thi cac chi so chinh:

- Tong so san pham.
- So don hang moi dang cho xu ly.
- Tong doanh thu tu cac don hang da hoan thanh.
- Danh sach san pham moi cap nhat.

### Quan Ly San Pham

Admin co the:

- Xem danh sach san pham.
- Them san pham moi.
- Sua thong tin san pham.
- Xoa san pham.
- Quan ly hinh anh, ten mon va gia ban.

### Quan Ly Don Hang

Admin va nhan vien co the:

- Xem danh sach don hang.
- Xem thong tin khach hang.
- Xem tong tien don hang.
- Cap nhat trang thai don hang.
- Xem chi tiet don hang.

Cac trang thai don hang gom:

- Cho xu ly.
- Dang giao.
- Hoan thanh.
- Da huy.

### Quan Ly Doanh Thu

He thong co trang `manage_revenue.php` de theo doi doanh thu, ho tro admin danh gia tinh hinh kinh doanh dua tren cac don hang da hoan thanh.

### Quan Ly Nhan Su/Nguoi Dung

Trang `manage_users.php` dung de quan ly danh sach tai khoan trong he thong, phuc vu viec phan quyen va theo doi nguoi dung.

## Cong Nghe Su Dung

### Backend

- PHP thuan.
- PDO de ket noi va thao tac MySQL.
- PHP Session de quan ly dang nhap va gio hang.
- MySQL/MariaDB de luu tru du lieu.

### Frontend

- HTML5.
- Tailwind CSS CDN.
- JavaScript thuan.
- Google Fonts.
- Material Symbols Rounded.

### Database

Du an su dung MySQL voi cac nhom bang chinh:

- `users`: luu thong tin tai khoan.
- `products`: luu san pham.
- `categories`: luu danh muc san pham.
- `orders`: luu don hang.
- `order_details`: luu chi tiet don hang.
- `coupons`: luu ma giam gia.
- `coupon_history`: luu lich su su dung ma giam gia.

## Cau Truc Thu Muc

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
|-- README.md
```

## Yeu Cau He Thong

De chay du an tren may local, can co:

- PHP 8.0 tro len.
- MySQL hoac MariaDB.
- Apache/Nginx hoac XAMPP, Laragon, WAMP.
- Trinh duyet web hien dai.
- Ket noi internet de tai Tailwind CSS CDN, Google Fonts va Material Symbols.

Khuyen nghi dung:

- XAMPP neu hoc tap co ban.
- Laragon neu muon cau hinh nhanh va gon.

## Huong Dan Cai Dat

### Buoc 1: Tai source code

Clone du an tu GitHub:

```bash
git clone https://github.com/USERNAME/coffee_app.git
```

Hoac tai file ZIP ve va giai nen.

### Buoc 2: Dua project vao thu muc web server

Neu dung XAMPP:

```text
C:/xampp/htdocs/coffee_app
```

Neu dung Laragon:

```text
C:/laragon/www/coffee_app
```

### Buoc 3: Tao database

Mo phpMyAdmin hoac MySQL client va tao database:

```sql
CREATE DATABASE coffee_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sau do import file database `.sql` neu du an co cung cap.

### Buoc 4: Cau hinh ket noi database

Mo file:

```text
config/db.php
```

Kiem tra thong tin ket noi:

```php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "coffee_db";
```

Neu MySQL cua ban co mat khau, hay thay `$pass` bang mat khau tuong ung.

### Buoc 5: Chay website

Truy cap tren trinh duyet:

```text
http://localhost/coffee_app/
```

## Cau Hinh Database

File cau hinh database nam tai:

```text
config/db.php
```

Du an dang su dung PDO:

```php
$conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

Neu dua source len GitHub public, nen tao them file:

```text
config/db.example.php
```

Va tranh dua thong tin database that len repository public.

## Huong Dan Su Dung

### Khach Hang

1. Truy cap trang chu.
2. Vao trang Menu.
3. Chon mon va them vao gio hang.
4. Vao gio hang de kiem tra san pham.
5. Chuyen sang thanh toan.
6. Dien thong tin nhan hang.
7. Ap dung ma giam gia neu co.
8. Chon COD hoac chuyen khoan QR.
9. Xac nhan dat hang.
10. Theo doi lich su don hang neu da dang nhap.

### Admin/Nhan Vien

1. Dang nhap bang tai khoan co quyen admin hoac employee.
2. Vao khu vuc quan tri.
3. Theo doi dashboard.
4. Cap nhat san pham va don hang.
5. Xem doanh thu va quan ly nguoi dung.

## Phan Quyen Nguoi Dung

He thong co cac vai tro chinh:

| Vai tro | Quyen han |
|---|---|
| Khach hang | Xem san pham, dat hang, xem lich su don hang |
| Employee | Quan ly va cap nhat don hang |
| Admin | Quan ly san pham, don hang, doanh thu, nguoi dung va dashboard |

Mot so trang trong `admin/` yeu cau nguoi dung phai dang nhap va co role phu hop.

## Quy Trinh Dat Hang

```text
Xem menu
-> Them san pham vao gio hang
-> Kiem tra gio hang
-> Thanh toan
-> Ap dung ma giam gia
-> Tao don hang
-> Luu chi tiet don hang
-> Cong diem tich luy neu da dang nhap
-> Chuyen den trang thanh cong hoac QR thanh toan
```

Khi tao don hang thanh cong, he thong se:

- Luu thong tin don vao bang `orders`.
- Luu tung san pham vao bang `order_details`.
- Tru gia tri ma giam gia neu co.
- Luu lich su dung coupon.
- Cong diem cho nguoi dung dua tren tong tien.
- Xoa gio hang sau khi dat hang.

## Ghi Chu Bao Mat

Du an da co mot so diem bao mat co ban:

- Mat khau duoc bam bang `password_hash`.
- Dang nhap kiem tra bang `password_verify`.
- Mot so truy van su dung prepared statement.
- Trang admin co kiem tra session va role.

Can luu y khi dua len moi truong that:

- Khong public thong tin database that.
- Nen doi QR thanh toan neu la tai khoan ca nhan.
- Nen them CSRF token cho cac form quan tri.
- Nen validate du lieu dau vao chat che hon.
- Nen thong nhat tat ca truy van SQL sang prepared statement.
- Nen cau hinh HTTPS khi deploy.
- Nen gioi han quyen truy cap file cau hinh.

## Du Lieu Va Hinh Anh

Thu muc `images/` chua hinh anh san pham, banner va QR thanh toan. Cac anh san pham giup website hien thi truc quan hon.

Neu public repository, can kiem tra:

- Anh co ban quyen su dung hay khong.
- `qrcode.jpg` co phai QR thanh toan that hay khong.
- Anh co dung dung luong hop ly cho GitHub hay khong.

## De Xuat File Nen Dua Len GitHub

Nen dua:

- Toan bo file `.php` cua du an.
- Thu muc `admin/`.
- Thu muc `includes/`.
- Thu muc `images/` neu anh duoc phep public.
- Thu muc `config/` nhung nen can nhac tach file cau hinh that.
- File `README.md`.
- File database export, vi du `database.sql`.
- File `.gitignore`.

Khong nen dua:

- File `.env` neu co.
- Mat khau database that.
- File log.
- File backup tam.
- QR thanh toan ca nhan neu khong muon public.

## Goi Y .gitignore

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

## Huong Phat Trien

Trong tuong lai, du an co the phat trien them:

- Tim kiem san pham theo ten.
- Bo loc theo gia va danh muc.
- Trang chi tiet san pham.
- Upload anh san pham trong admin.
- Quan ly ma giam gia trong admin.
- Quan ly ton kho.
- Gui email xac nhan don hang.
- Tich hop thanh toan online thuc te.
- API rieng cho mobile app.
- Dashboard bieu do doanh thu theo ngay/thang.
- Responsive mobile menu hoan chinh hon.
- Nang cap bao mat voi CSRF token va middleware phan quyen.

## Trang Thai Du An

Du an dang o muc hoan thien cho demo/bao cao:

- Co giao dien nguoi dung.
- Co gio hang va thanh toan.
- Co dang nhap/dang ky.
- Co quan tri san pham va don hang.
- Co thong ke co ban.

Can bo sung file database export de nguoi khac co the cai dat va chay day du ngay sau khi clone repository.

## Tac Gia

Du an Tree Green Coffee duoc phat trien phuc vu muc dich hoc tap, demo website ban hang va quan ly quan ca phe.

Neu su dung du an nay cho bao cao, co the bo sung them:

- Ho va ten sinh vien.
- Ma so sinh vien.
- Lop.
- Mon hoc.
- Giang vien huong dan.
- Truong/khoa.

