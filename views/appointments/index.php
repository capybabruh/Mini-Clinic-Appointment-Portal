<h1>Danh sách lịch hẹn khám</h1>
<p class="subtitle">Tất cả lịch hẹn đã được đặt qua cổng portal.</p>

<div style="margin-bottom:18px;">
    <a class="btn primary" href="/appointments/create">+ Đặt lịch mới</a>
</div>

<?php if (empty($items)): ?>
    <div class="card" style="text-align:center; color:#64748b; padding:40px;">
        Chưa có lịch hẹn nào. <a href="/appointments/create">Đặt lịch đầu tiên</a>.
    </div>
<?php else: ?>
    <div class="card" style="padding:0; overflow:hidden;">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bệnh nhân</th>
                        <th>Email</th>
                        <th>Điện thoại</th>
                        <th>Chuyên khoa</th>
                        <th>Trạng thái</th>
                        <th>Thời gian đặt</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= h($item['id']) ?></td>
                        <td><?= h($item['patient_name']) ?></td>
                        <td><?= h($item['email']) ?></td>
                        <td><?= h($item['phone']) ?></td>
                        <td><?= h($item['specialty']) ?></td>
                        <td><span class="badge pending"><?= h($item['status']) ?></span></td>
                        <td><?= h($item['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
