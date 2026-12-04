<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="page-header">
    <h2>All Memberships</h2>
    <a href="<?= url('admin/assignMembership') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Assign Membership</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-toolbar">
            <div class="search-wrap"><i class="fas fa-magnifying-glass"></i><input type="text" id="searchInput" class="form-control search-input" placeholder="Search memberships..."></div>
        </div>
        <table class="table" id="membersTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Plan</th>
                    <th>Start</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($memberships)): ?>
                <tr><td colspan="7" class="text-center text-muted">No memberships found.</td></tr>
            <?php else: ?>
                <?php foreach ($memberships as $i => $ms): ?>
                <tr>
                    <td class="align-middle text-center"><?= $i + 1 ?></td>
                    <td class="align-middle">
                        <strong><?= e($ms['full_name']) ?></strong><br>
                        <small class="text-muted"><?= e($ms['email']) ?></small>
                    </td>
                    <td class="align-middle">
                        <?= e($ms['plan_name']) ?><br>
                        <small class="text-muted"><?= formatMoney($ms['price']) ?></small>
                    </td>
                    <td class="align-middle"><?= formatDate($ms['start_date']) ?></td>
                    <td class="align-middle">
                        <?= formatDate($ms['expiry_date']) ?>
                        <?php $d = daysUntilExpiry($ms['expiry_date']); ?>
                        <?php if ($ms['status'] === 'active' && $d <= 7 && $d >= 0): ?>
                            <br><small class="text-warning"><i class="fas fa-triangle-exclamation"></i> <?= $d ?> days left</small>
                        <?php endif; ?>
                    </td>
                    <td class="align-middle"><?= statusBadge($ms['status']) ?></td>
                    <td class="align-middle text-center" style="width: 100px;">
                        <?php if ($ms['status'] === 'active'): ?>
                            <a href="<?= url('admin/suspendMembership/' . $ms['membership_id']) ?>" class="btn btn-sm btn-info" onclick="return confirm('Pause this membership?')">
                                Pause
                            </a>
                        <?php elseif ($ms['status'] === 'suspended'): ?>
                            <a href="<?= url('admin/activateMembership/' . $ms['membership_id']) ?>" class="btn btn-sm btn-info">
                                Resume
                            </a>
                        <?php endif; ?>
                    </td>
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
    icon: '<?= $flash['type'] ?>',
    title: 'Notification',
    text: '<?= e($flash['message']) ?>',
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

<style>
.actions-cell { white-space: nowrap; }
.btn-sm { white-space: nowrap; }
</style>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("searchInput");
    const table = document.getElementById("membersTable");
    const rows = table.getElementsByTagName("tr");

    searchInput.addEventListener("keyup", function() {
        const filter = this.value.toLowerCase();

        for (let i = 1; i < rows.length; i++) { 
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