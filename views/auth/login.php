<h1>Đăng nhập nhân viên phòng khám</h1>
<p class="subtitle">Tài khoản demo: <strong>doctor@clinic.com</strong> / <strong>123456</strong></p>

<form method="post" action="/login" class="card" style="max-width:480px;">

    <div class="form-group">
        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= h($old['email'] ?? '') ?>"
            class="<?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
            placeholder="doctor@clinic.com"
            autocomplete="username"
        >
        <?php if (!empty($errors['email'])): ?>
            <div class="error-text"><?= h($errors['email']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="password">Mật khẩu</label>
        <input
            type="password"
            id="password"
            name="password"
            class="<?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
            placeholder="••••••"
            autocomplete="current-password"
        >
        <?php if (!empty($errors['password'])): ?>
            <div class="error-text"><?= h($errors['password']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group" style="display:flex; align-items:center; gap:8px;">
        <input type="checkbox" id="remember_me" name="remember_me" value="1" style="width:auto;">
        <label for="remember_me" style="margin:0; font-weight:400;">Remember me</label>
    </div>
    <p style="font-size:12px; color:#64748b; margin-bottom:18px;">
        ⚠️ Lab04 chỉ giới thiệu rủi ro của remember me. Tuyệt đối không lưu password trong cookie.
        Nếu triển khai thật, cần dùng token riêng, lưu token hash ở server và có cơ chế thu hồi.
    </p>

    <div class="btn-row">
        <button class="btn primary" type="submit">🔑 Đăng nhập</button>
        <a class="btn secondary" href="/">← Về trang chủ</a>
    </div>

</form>
