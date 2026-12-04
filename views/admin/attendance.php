<?php require_once ROOT . 'views/layouts/header.php'; ?>

<?php
    $isToday    = ($range === 'today');
    $baseAtt    = url('admin/attendance');
    $exportUrl  = url('admin/exportAttendance') . '&' . http_build_query(['range' => $range, 'from' => $from, 'to' => $to]);
    $heading    = $isToday ? "Today's Log" : ($rangeShort === 'Selected Range' ? 'Attendance Log' : $rangeShort . "'s Log");
    if ($range === 'week')  { $heading = "This Week's Log"; }
    if ($range === 'month') { $heading = "This Month's Log"; }
?>

<div class="page-header">
    <div>
        <h2><?= e($heading) ?></h2>
        <span class="page-sub"><?= e($rangeLabel) ?></span>
    </div>
    <div class="page-header-right">
        <a href="<?= $exportUrl ?>" class="btn btn-secondary" id="exportBtn"><i class="fas fa-file-csv"></i> Export CSV</a>
        <button class="btn btn-primary" id="checkinBtn">+ Check-in Member</button>
    </div>
</div>

<!-- Totals -->
<div class="stats-grid">
    <div class="stat-card stat-purple">
        <span class="stat-number"><?= (int)$todayStats['unique_members'] ?></span>
        <span class="stat-label">Total Gym Members Today</span>
    </div>
    <div class="stat-card stat-blue">
        <span class="stat-number"><?= (int)$todayStats['still_inside'] ?></span>
        <span class="stat-label">Currently In Gym</span>
    </div>
    <?php if (!$isToday): ?>
    <div class="stat-card stat-pink">
        <span class="stat-number"><?= (int)$stats['unique_members'] ?></span>
        <span class="stat-label">Gym Members (<?= e($rangeShort) ?>)</span>
    </div>
    <?php endif; ?>
    <div class="stat-card stat-purple">
        <span class="stat-number"><?= (int)$stats['total_checkins'] ?></span>
        <span class="stat-label">Check-ins (<?= e($rangeShort) ?>)</span>
    </div>
</div>

<!-- Date filter -->
<div class="filter-bar">
    <div class="range-tabs">
        <a href="<?= $baseAtt ?>&range=today" class="range-tab <?= $range === 'today' ? 'active' : '' ?>">Today</a>
        <a href="<?= $baseAtt ?>&range=week"  class="range-tab <?= $range === 'week' ? 'active' : '' ?>">This Week</a>
        <a href="<?= $baseAtt ?>&range=month" class="range-tab <?= $range === 'month' ? 'active' : '' ?>">This Month</a>
        <button type="button" class="range-tab <?= $range === 'custom' ? 'active' : '' ?>" id="customToggle">Specific Range</button>
    </div>

    <form method="GET" action="<?= BASE_URL ?>index.php" class="custom-range" id="customRange" style="display: <?= $range === 'custom' ? 'flex' : 'none' ?>;">
        <input type="hidden" name="url" value="admin/attendance">
        <input type="hidden" name="range" value="custom">
        <label>From <input type="date" name="from" class="form-control" value="<?= e($from) ?>" required></label>
        <label>To <input type="date" name="to" class="form-control" value="<?= e($to) ?>" required></label>
        <button type="submit" class="btn btn-primary btn-sm">Apply</button>
    </form>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-toolbar">
            <div class="search-wrap"><i class="fas fa-magnifying-glass"></i><input type="text" id="searchInput" class="form-control search-input" placeholder="Search attendance..."></div>
        </div>
        <table class="table" id="membersTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Duration</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($attendance)): ?>
                <tr><td colspan="6" class="text-center text-muted">No attendance records found for this period.</td></tr>
            <?php else: ?>
                <?php foreach ($attendance as $i => $att): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <strong><?= e($att['full_name']) ?></strong><br>
                        <small class="text-muted"><?= e($att['email']) ?></small>
                    </td>
                    <td><?= formatDateTime($att['checkin_time']) ?></td>
                    <td><?= $att['checkout_time'] ? formatDateTime($att['checkout_time']) : '<span class="badge badge-success">Still in gym</span>' ?></td>
                    <td>
                        <?php if ($att['checkout_time']): ?>
                            <?= formatDuration($att['checkin_time'], $att['checkout_time']) ?>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <?php if (!$att['checkout_time']): ?>
                            <a href="<?= url('admin/checkout/' . $att['attendance_id']) ?>" class="btn btn-sm btn-danger">Check-out</a>
                        <?php else: ?>
                            <span class="text-muted">Done</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Check-in Modal -->
<div class="modal" id="checkinModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fas fa-calendar-check"></i> Check In Member</h3>
            <button class="modal-close" id="modalClose">&times;</button>
        </div>
        <form method="POST" action="<?= url('admin/checkin') ?>">
            <div class="form-group">
                <label>Select Member</label>
                <select name="member_id" class="form-control" required>
                    <option value="">-- Choose Member --</option>
                    <?php
                    $memberModel = new MemberModel();
                    foreach ($memberModel->getAll() as $m): ?>
                        <option value="<?= $m['member_id'] ?>"><?= e($m['full_name']) ?> (<?= e($m['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Confirm Check-in</button>
        </form>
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

<script>
document.addEventListener("DOMContentLoaded", function() {

    const modal = document.getElementById('checkinModal');

    document.getElementById('checkinBtn').onclick = function() {
        modal.classList.add('open');
    };

    const customToggle = document.getElementById('customToggle');
    const customRange  = document.getElementById('customRange');
    customToggle.onclick = function() {
        customRange.style.display = (customRange.style.display === 'none') ? 'flex' : 'none';
    };

    document.getElementById('modalClose').onclick = function() {
        modal.classList.remove('open');
    };

    document.querySelector('#checkinModal form').addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "Confirm check-in of this member?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Check-in',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                e.target.submit();
            }
        });
    });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const searchInput = document.getElementById("searchInput");
    const table = document.getElementById("membersTable");
    const rows = table.getElementsByTagName("tr");

    searchInput.addEventListener("keyup", function() {
        const filter = this.value.toLowerCase();

        for (let i = 1; i < rows.length; i++) { 
            // start at 1 skip header
            let rowText = rows[i].textContent.toLowerCase();

            if (rowText.includes(filter)) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    });

});
</script>