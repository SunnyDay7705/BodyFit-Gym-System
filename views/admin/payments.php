<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="page-header">
    <h2>All Payments</h2>
    <div class="page-header-right">
        <span class="revenue-badge"><i class="fas fa-peso-sign"></i> Total Revenue: <?= formatMoney($revenue ?? 0) ?></span>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-toolbar">
            <div class="search-wrap"><i class="fas fa-magnifying-glass"></i><input type="text" id="searchInput" class="form-control search-input" placeholder="Search payments..."></div>
        </div>
        <table class="table" id="membersTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($payments)): ?>
                <tr><td colspan="7" class="text-center text-muted">No payment records found.</td></tr>
            <?php else: ?>
                <?php foreach ($payments as $i => $py): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <strong><?= e($py['full_name']) ?></strong><br>
                        <small class="text-muted"><?= e($py['email']) ?></small>
                    </td>
                    <td><?= e($py['plan_name']) ?></td>
                    <td><strong><?= formatMoney($py['amount']) ?></strong></td>
                    <td><span class="badge badge-info"><?= ucfirst(e($py['payment_method'])) ?></span></td>
                    <td><?= formatDate($py['payment_date']) ?></td>
                    <td><?= statusBadge($py['payment_status']) ?></td>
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