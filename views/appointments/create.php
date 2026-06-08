<h1>Đặt lịch khám / Tư vấn</h1>
<p class="subtitle">Điền thông tin bên dưới để đặt lịch khám tại phòng khám.</p>

<?php if (!empty($errors['_global'])): ?>
    <div class="alert error"><?= h($errors['_global']) ?></div>
<?php endif; ?>

<form method="post" action="/appointments" class="card">

    <div class="form-group">
        <label for="patient_name">Họ tên bệnh nhân <span style="color:#dc2626">*</span></label>
        <input
            type="text"
            id="patient_name"
            name="patient_name"
            value="<?= h($old['patient_name'] ?? '') ?>"
            class="<?= !empty($errors['patient_name']) ? 'is-invalid' : '' ?>"
            placeholder="Nguyễn Văn A"
        >
        <?php if (!empty($errors['patient_name'])): ?>
            <div class="error-text"><?= h($errors['patient_name']) ?></div>
        <?php endif; ?>
    </div>

    <div class="grid-2">
        <div class="form-group">
            <label for="email">Email <span style="color:#dc2626">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= h($old['email'] ?? '') ?>"
                class="<?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                placeholder="example@email.com"
            >
            <?php if (!empty($errors['email'])): ?>
                <div class="error-text"><?= h($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="phone">Số điện thoại <span style="color:#dc2626">*</span></label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="<?= h($old['phone'] ?? '') ?>"
                class="<?= !empty($errors['phone']) ? 'is-invalid' : '' ?>"
                placeholder="0901234567"
            >
            <?php if (!empty($errors['phone'])): ?>
                <div class="error-text"><?= h($errors['phone']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-group">
        <label for="specialty">Chuyên khoa cần tư vấn <span style="color:#dc2626">*</span></label>
        <select
            id="specialty"
            name="specialty"
            class="<?= !empty($errors['specialty']) ? 'is-invalid' : '' ?>"
        >
            <option value="">-- Chọn chuyên khoa --</option>
            <option value="general"      <?= (($old['specialty'] ?? '') === 'general')      ? 'selected' : '' ?>>Đa khoa (General)</option>
            <option value="cardiology"   <?= (($old['specialty'] ?? '') === 'cardiology')   ? 'selected' : '' ?>>Tim mạch (Cardiology)</option>
            <option value="dermatology"  <?= (($old['specialty'] ?? '') === 'dermatology')  ? 'selected' : '' ?>>Da liễu (Dermatology)</option>
            <option value="orthopedics"  <?= (($old['specialty'] ?? '') === 'orthopedics')  ? 'selected' : '' ?>>Xương khớp (Orthopedics)</option>
            <option value="pediatrics"   <?= (($old['specialty'] ?? '') === 'pediatrics')   ? 'selected' : '' ?>>Nhi khoa (Pediatrics)</option>
        </select>
        <?php if (!empty($errors['specialty'])): ?>
            <div class="error-text"><?= h($errors['specialty']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="symptoms">Mô tả triệu chứng (tùy chọn, tối đa 500 ký tự)</label>
        <textarea
            id="symptoms"
            name="symptoms"
            class="<?= !empty($errors['symptoms']) ? 'is-invalid' : '' ?>"
            placeholder="Mô tả ngắn gọn triệu chứng hoặc lý do khám..."
        ><?= h($old['symptoms'] ?? '') ?></textarea>
        <?php if (!empty($errors['symptoms'])): ?>
            <div class="error-text"><?= h($errors['symptoms']) ?></div>
        <?php endif; ?>
    </div>

    <!-- Honeypot: ẩn với CSS, bot thường điền vào đây -->
    <div class="honeypot" aria-hidden="true">
        <label>Website (để trống)</label>
        <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="btn-row">
        <button class="btn primary" type="submit">📋 Xác nhận đặt lịch</button>
        <a class="btn secondary" href="/appointments">← Quay lại danh sách</a>
    </div>

</form>
