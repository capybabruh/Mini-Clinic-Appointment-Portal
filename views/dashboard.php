<h1>Dashboard nhân viên</h1>
<p class="subtitle">Chỉ tài khoản đã đăng nhập mới truy cập được trang này.</p>

<div class="card">
    <h2>Xin chào, <?= h($_SESSION['user_name'] ?? '') ?></h2>
    <p style="color:#64748b; margin:6px 0 18px; font-size:14px;">
        Bạn đang đăng nhập với vai trò <strong><?= h($_SESSION['role'] ?? '') ?></strong>.
    </p>

    <div class="info-grid">
        <div class="info-item">
            <div class="label">User ID</div>
            <div class="value"><?= h((string)($_SESSION['user_id'] ?? '')) ?></div>
        </div>
        <div class="info-item">
            <div class="label">Role</div>
            <div class="value"><?= h($_SESSION['role'] ?? '') ?></div>
        </div>
        <div class="info-item">
            <div class="label">Đăng nhập lúc</div>
            <div class="value"><?= h(date('d/m/Y H:i:s', $_SESSION['login_at'] ?? time())) ?></div>
        </div>
        <div class="info-item">
            <div class="label">Hoạt động gần nhất</div>
            <div class="value"><?= h(date('d/m/Y H:i:s', $_SESSION['last_activity_at'] ?? time())) ?></div>
        </div>
    </div>

    <div class="btn-row" style="margin-top:20px;">
        <a class="btn secondary" href="/session-demo">Xem Session JSON (debug)</a>
        <a class="btn primary"   href="/appointments">Xem danh sách lịch hẹn</a>
        <form method="post" action="/logout" class="inline-form">
            <button class="btn danger" type="submit">Đăng xuất</button>
        </form>
    </div>
</div>

<div class="card" style="margin-top:6px; background:#fffbeb; border-color:#fde68a;">
    <h2 style="color:#92400e; font-size:15px;">Ghi chú kỹ thuật</h2>
    <ul style="margin:10px 0 0 18px; color:#78350f; font-size:14px; line-height:1.8;">
        <li><code>session_regenerate_id(true)</code> đã được gọi ngay sau khi xác thực login thành công.</li>
        <li>Session cookie được cấu hình: <strong>HttpOnly</strong>, <strong>SameSite=Lax</strong>, Secure theo môi trường.</li>
        <li>Idle timeout: 15 phút.</li>
        <li>Logout sạch: xóa <code>$_SESSION</code>, <code>session_destroy()</code> và xóa cookie.</li>
    </ul>
</div>
