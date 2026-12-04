<?php require_once ROOT . 'views/layouts/header.php'; ?>

<!-- Overview cards -->
<div class="stats-grid">
    <div class="stat-card stat-purple">
        <span class="stat-number"><?= (int)($totalMembers ?? 0) ?></span>
        <span class="stat-label">Total Members</span>
    </div>
    <div class="stat-card stat-blue">
        <span class="stat-number"><?= (int)($activeMembers ?? 0) ?></span>
        <span class="stat-label">Active Members</span>
    </div>
    <div class="stat-card stat-pink">
        <span class="stat-number"><?= (int)($activeMemberships ?? 0) ?></span>
        <span class="stat-label">Active Memberships</span>
    </div>
    <div class="stat-card stat-purple">
        <span class="stat-number"><?= (int)($expiredMemberships ?? 0) ?></span>
        <span class="stat-label">Expired Memberships</span>
    </div>
    <div class="stat-card stat-blue">
        <span class="stat-number"><?= (int)($todayAttendance ?? 0) ?></span>
        <span class="stat-label">Today's Check-ins</span>
    </div>
</div>

<?php
// ── Revenue chart data (Jan–Dec of the current year) ──────────────────────
$year   = (int)date('Y');
$nowM   = (int)date('n');
$byMonth = [];
foreach (($monthlySeries ?? []) as $row) {
    $byMonth[$row['month']] = (float)$row['total'];
}
$points = [];
for ($m = 1; $m <= 12; $m++) {
    $key = sprintf('%04d-%02d', $year, $m);
    $points[$m] = $byMonth[$key] ?? 0.0;
}
$maxV   = max(max($points), 1);
$mag    = pow(10, floor(log10($maxV)));
$step   = $mag / 2;
$niceMax = max(ceil($maxV / $step) * $step, 1);

$W = 900; $H = 230; $L = 62; $R = 16; $T = 14; $B = 34;
$px = fn($m) => $L + ($m - 1) * (($W - $L - $R) / 11);
$py = fn($v) => $T + ($H - $T - $B) * (1 - $v / $niceMax);

$line = []; 
for ($m = 1; $m <= $nowM; $m++) { $line[] = round($px($m), 1) . ',' . round($py($points[$m]), 1); }
$baseY = $H - $B;
$area = $line ? 'M' . round($px(1),1) . ',' . $baseY . ' L' . implode(' L', $line) . ' L' . round($px($nowM),1) . ',' . $baseY . ' Z' : '';
$monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

$yearlyGrowth  = (!empty($lastYearRevenue)  && $lastYearRevenue  > 0) ? (($yearlyRevenue  - $lastYearRevenue)  / $lastYearRevenue)  * 100 : null;
$monthlyGrowth = (!empty($lastMonthRevenue) && $lastMonthRevenue > 0) ? (($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : null;
?>

<!-- Revenue -->
<div class="revenue-panel">
    <div class="revenue-head">
        <p class="stats-section-label">Revenue</p>
        <span class="revenue-total"><?= formatMoney($yearlyRevenue ?? 0) ?><small>this year</small></span>
    </div>
    <div class="revenue-chart">
        <svg viewBox="0 0 <?= $W ?> <?= $H ?>" role="img" aria-label="Monthly revenue for <?= $year ?>">
            <?php for ($i = 0; $i <= 3; $i++):
                $val = $niceMax * $i / 3; $y = $py($val); ?>
                <line x1="<?= $L ?>" x2="<?= $W - $R ?>" y1="<?= round($y,1) ?>" y2="<?= round($y,1) ?>" stroke="#4b3577" stroke-width="1"/>
                <text x="<?= $L - 8 ?>" y="<?= round($y,1) + 4 ?>" text-anchor="end" font-size="11" fill="#b6a5d4"><?= number_format($val) ?></text>
            <?php endfor; ?>
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <text x="<?= round($px($m),1) ?>" y="<?= $H - 10 ?>" text-anchor="middle" font-size="11" fill="#b6a5d4"><?= $monthNames[$m-1] ?></text>
            <?php endfor; ?>
            <?php if ($area): ?>
                <path d="<?= $area ?>" fill="#ddffdd"/>
                <polyline points="<?= implode(' ', $line) ?>" fill="none" stroke="#15803d" stroke-width="2" stroke-linejoin="round"/>
                <?php for ($m = 1; $m <= $nowM; $m++): ?>
                    <circle cx="<?= round($px($m),1) ?>" cy="<?= round($py($points[$m]),1) ?>" r="3.2" fill="#15803d"><title><?= $monthNames[$m-1] ?>: <?= formatMoney($points[$m]) ?></title></circle>
                <?php endfor; ?>
            <?php endif; ?>
        </svg>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Expiring Memberships -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-triangle-exclamation"></i> Expiring Within 7 Days</h3>
        </div>
        <div class="card-body card-body-scroll">
            <?php if (empty($expiringMemberships ?? [])): ?>
                <p class="text-muted text-center">No memberships expiring soon.</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr><th>Member</th><th>Plan</th><th>Expiry</th><th>Days Left</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach (($expiringMemberships ?? []) as $ms): ?>
                        <tr>
                            <td><?= e($ms['full_name']) ?></td>
                            <td><?= e($ms['plan_name']) ?></td>
                            <td><?= formatDate($ms['expiry_date']) ?></td>
                            <td><span class="badge badge-warning"><?= daysUntilExpiry($ms['expiry_date']) ?> days</span></td>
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
            <h3><i class="fas fa-clock"></i> Recent Check-ins</h3>
            <a href="<?= url('admin/attendance') ?>" class="card-link">View All</a>
        </div>
        <div class="card-body card-body-scroll">
            <?php if (empty($recentAttendance ?? [])): ?>
                <p class="text-muted text-center">No check-ins today.</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr><th>Member</th><th>Check-in</th><th>Check-out</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach (($recentAttendance ?? []) as $att): ?>
                        <tr>
                            <td><?= e($att['full_name']) ?></td>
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
    icon: '<?= $flash['type'] ?>',
    title: 'Notification',
    text: '<?= e($flash['message']) ?>',
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>