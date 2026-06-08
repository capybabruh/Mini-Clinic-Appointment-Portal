<h1>Lab04 – Mini Clinic Appointment Portal</h1>
<p class="subtitle">Cổng đặt lịch khám & tư vấn phòng khám | PHP Secure Forms, PRG, Anti-spam & Session</p>

<div class="grid-2">
    <div class="feature-card">
        <h2>Secure Form</h2>
        <p>GET/POST đúng role. Đọc input an toàn qua <code>$_POST</code>, trim và escape output bằng <code>h()</code>.</p>
    </div>
    <div class="feature-card">
        <h2>Validation + PRG</h2>
        <p>Server-side validation đầy đủ. Flash old/errors giữ dữ liệu cũ. PRG tránh submit trùng khi refresh.</p>
    </div>
    <div class="feature-card">
        <h2>Anti-spam</h2>
        <p>Honeypot field ẩn chặn bot đơn giản. Rate limit 5 giây qua session ngăn submit liên tục.</p>
    </div>
    <div class="feature-card">
        <h2>🔑 Login / Session</h2>
        <p>Cookie flags HttpOnly + SameSite. <code>session_regenerate_id(true)</code> sau login. Idle timeout. Logout sạch.</p>
    </div>
</div>

<div class="card" style="margin-top:24px;">
    <h2>Bắt đầu</h2>
    <p style="margin:10px 0 16px; color:#4a5568;">Truy cập các chức năng chính của portal:</p>
    <div class="btn-row">
        <a class="btn primary" href="/appointments/create">Đặt lịch khám</a>
        <a class="btn secondary" href="/appointments">Xem danh sách lịch hẹn</a>
        <a class="btn secondary" href="/login">🔑 Đăng nhập nhân viên</a>
    </div>
</div>
