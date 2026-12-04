<?php require_once ROOT . 'views/layouts/header.php'; ?>

<!-- Active Membership -->
<?php if (!empty($active)): ?>
<div class="card mb-4">
    <div class="card-header"><h3><i class="fas fa-circle-check text-success"></i> Active Membership</h3></div>
    <div class="card-body">
        <div class="info-grid">
            <div class="info-item"><span class="info-label">Plan</span><span class="info-val"><?= e($active['plan_name']) ?></span></div>
            <div class="info-item"><span class="info-label">Price</span><span class="info-val"><?= formatMoney($active['price']) ?></span></div>
            <div class="info-item"><span class="info-label">Start Date</span><span class="info-val"><?= formatDate($active['start_date']) ?></span></div>
            <div class="info-item"><span class="info-label">Expiry Date</span><span class="info-val"><?= formatDate($active['expiry_date']) ?></span></div>
            <div class="info-item"><span class="info-label">Days Remaining</span>
                <span class="info-val <?= ($daysLeft ?? 0) <= 7 ? 'text-warning' : 'text-success' ?>">
                    <?= $daysLeft ?? 0 ?> day<?= ($daysLeft ?? 0) !== 1 ? 's' : '' ?>
                </span>
            </div>
            <div class="info-item"><span class="info-label">Status</span><span class="info-val"><?= statusBadge($active['status']) ?></span></div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="card mb-4">
    <div class="card-body text-center">
        <i class="fas fa-id-card-slash" style="font-size:3rem;color:var(--muted);margin-bottom:1rem;"></i>
        <p class="text-muted">You have no active membership. Contact admin to get started.</p>
    </div>
</div>
<?php endif; ?>

<!-- Available Plans -->
<div class="card mb-4">
    <div class="card-header"><h3><i class="fas fa-list"></i> Available Plans</h3></div>
    <div class="card-body">
        <div class="plans-grid">
            <?php foreach (($plans ?? []) as $p): ?>
            <div class="plan-card">
                <div class="plan-header">
                    <h3><?= e($p['name']) ?></h3>
                    <span class="plan-price"><?= formatMoney($p['price']) ?></span>
                </div>
                <div class="plan-body">
                    <p class="plan-duration"><i class="fas fa-calendar-days"></i> <?= $p['duration_days'] ?> days</p>
                    <p class="plan-desc"><?= e($p['description'] ?? '—') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Membership History -->
<div class="card">
    <div class="card-header"><h3><i class="fas fa-clock-rotate-left"></i> Membership History</h3></div>
    <div class="card-body">
        <table class="table">
            <thead><tr><th>Plan</th><th>Start</th><th>Expiry</th><th>Status</th></tr></thead>
            <tbody>
            <?php if (empty($memberships)): ?>
                <tr><td colspan="4" class="text-center text-muted">No membership history.</td></tr>
            <?php else: ?>
                <?php foreach ($memberships as $ms): ?>
                <tr>
                    <td><?= e($ms['plan_name']) ?></td>
                    <td><?= formatDate($ms['start_date']) ?></td>
                    <td><?= formatDate($ms['expiry_date']) ?></td>
                    <td><?= statusBadge($ms['status']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($flash)): ?>
<script>
Swal.fire({
    icon: '<?= $flash['type'] ?>', // success, error, warning, info
    title: 'Notification',
    text: '<?= e($flash['message']) ?>',
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>