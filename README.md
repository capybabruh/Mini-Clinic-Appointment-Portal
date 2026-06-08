
# Lab04 – Mini Clinic Appointment Portal

**Bài toán:** Mini Clinic Appointment Portal – cổng đặt lịch khám/tư vấn phòng khám.

## Yêu cầu môi trường

- PHP >= 8.1
- Composer

## Cài đặt & chạy

```bash
cd lab04-clinic-appointment
composer install
php -S localhost:8000 -t public
```

Mở trình duyệt: http://localhost:8000

## Tài khoản demo

| Email | Password | Role |
|---|---|---|
| doctor@clinic.com | 123456 | doctor |

## Cấu trúc thư mục

```
lab04-clinic-appointment/
├── app/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AppointmentController.php
│   │   ├── AuthController.php
│   │   └── DashboardController.php
│   ├── Core/
│   │   └── Router.php
│   └── Support/
│       └── helpers.php
├── public/
│   ├── index.php          ← Front Controller
│   └── assets/style.css
├── storage/
│   └── appointments.json  ← Lưu dữ liệu lịch hẹn
├── views/
│   ├── layout.php
│   ├── home.php
│   ├── dashboard.php
│   ├── appointments/
│   │   ├── index.php
│   │   └── create.php
│   ├── auth/login.php
│   └── errors/{404,405}.php
└── composer.json
```

## Các route

| Method | URL | Ý nghĩa |
|---|---|---|
| GET | / | Trang tổng quan |
| GET | /appointments | Danh sách lịch hẹn |
| GET | /appointments/create | Form đặt lịch |
| POST | /appointments | Validate + lưu JSON + redirect |
| GET | /login | Form đăng nhập |
| POST | /login | Xác thực + regenerate session |
| POST | /logout | Logout sạch |
| GET | /dashboard | Dashboard (yêu cầu đăng nhập) |
| GET | /session-demo | Debug session JSON |

## Kỹ thuật đã áp dụng

- PRG (Post/Redirect/Get) – tránh submit trùng khi refresh
- Flash message – success/error hiện một lần rồi biến mất
- Server-side validation – required, email, phone pattern, length, in-list
- Old input – giữ lại dữ liệu cũ khi có lỗi
- Honeypot – chặn bot điền form ẩn
- Rate limit – chặn submit quá nhanh (5 giây) qua session
- Session cookie flags – HttpOnly, SameSite=Lax, Secure theo môi trường
- session_regenerate_id(true) – chống session fixation sau login
- Idle timeout – tự logout sau 15 phút không hoạt động
- Logout sạch – xóa $_SESSION, session_destroy(), xóa cookie
- 404 / 405 – Router phân biệt URL không tồn tại vs. method sai
