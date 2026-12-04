<?php require_once ROOT . 'views/layouts/header.php'; ?>


<!-- Active Membership Card -->
<div class="membership-hero">
    <?php if (!empty($activeMembership)): ?>
    <div class="membership-card active-card">
        <div class="mc-top">
            <div>
                <span class="mc-gym">BODY FIT</span>
                <h2 class="mc-plan"><?= e($activeMembership['plan_name']) ?></h2>
            </div>
            <i class="fas fa-dumbbell mc-icon"></i>
        </div>
        <div class="mc-details">
            <div class="mc-item">
                <span class="mc-label">Member</span>
                <span class="mc-val"><?= e(currentUser()['full_name']) ?></span>
            </div>
            <div class="mc-item">
                <span class="mc-label">Start</span>
                <span class="mc-val"><?= formatDate($activeMembership['start_date']) ?></span>
            </div>
            <div class="mc-item">
                <span class="mc-label">Expires</span>
                <span class="mc-val"><?= formatDate($activeMembership['expiry_date']) ?></span>
            </div>
                <?php $dl = $daysLeft ?? 0; ?>
                <span class="mc-val <?= $dl <= 7 ? 'text-warning' : 'text-success' ?>">
                    <?= $dl ?> day<?= $dl !== 1 ? 's' : '' ?>
                </span>
            </div>
        <?php if (($daysLeft ?? 0) <= 7 && ($daysLeft ?? 0) >= 0): ?>
        <div class="mc-warning">
            <i class="fas fa-triangle-exclamation"></i>
            Your membership is expiring soon! Contact admin to renew.
        </div>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="membership-card inactive-card">
        <i class="fas fa-id-card-slash card-null-icon"></i>
        <h3>No Active Membership</h3>
        <p>Please contact the gym admin to assign a membership plan.</p>
    </div>
    <?php endif; ?>
</div>

<div class="dashboard-grid">
    <!-- Recent Payments -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-receipt"></i> Recent Payments</h3>
            <a href="<?= url('member/payments') ?>" class="card-link">View All</a>
        </div>
        <div class="card-body">
            <?php if (empty($recentPayments)): ?>
                <p class="text-muted text-center">No payment records yet.</p>
            <?php else: ?>
                <table class="table">
                    <thead><tr><th>Plan</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentPayments as $py): ?>
                        <tr>
                            <td><?= e($py['plan_name']) ?></td>
                            <td><?= formatMoney($py['amount']) ?></td>
                            <td><?= formatDate($py['payment_date']) ?></td>
                            <td><?= statusBadge($py['payment_status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Attendance -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-clock-rotate-left"></i> Recent Attendance</h3>
            <a href="<?= url('member/attendance') ?>" class="card-link">View All</a>
        </div>
        <div class="card-body">
            <?php if (empty($recentAttendance)): ?>
                <p class="text-muted text-center">No attendance records yet.</p>
            <?php else: ?>
                <table class="table">
                    <thead><tr><th>Check-in</th><th>Check-out</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentAttendance as $att): ?>
                        <tr>
                            <td><?= formatDateTime($att['checkin_time']) ?></td>
                            <td><?= $att['checkout_time'] ? formatDateTime($att['checkout_time']) : '<span class="badge badge-success">Active</span>' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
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