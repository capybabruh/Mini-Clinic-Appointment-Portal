<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Clinic Appointment Portal – Lab04</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">🏥 Mini Clinic Portal</span>
    <a href="/">Trang chủ</a>
    <a href="/appointments">Lịch hẹn</a>
    <a href="/appointments/create">Đặt lịch</a>
    <a href="/dashboard">Dashboard</a>

    <?php if (is_logged_in()): ?>
        <form method="post" action="/logout" class="inline-form">
            <button type="submit" class="link-button">Đăng xuất</button>
        </form>
    <?php else: ?>
        <a href="/login">Đăng nhập</a>
    <?php endif; ?>
</nav>

<div class="container">

    <?php if ($success = flash_get('success')): ?>
        <div class="alert success"><?= h($success) ?></div>
    <?php endif; ?>

    <?php if ($error = flash_get('error')): ?>
        <div class="alert error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php require view_path($view); ?>

</div>

</body>
</html>
