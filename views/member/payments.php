<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="page-header">
    <h2>Payments</h2>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr><th>#</th><th>Plan</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php if (empty($payments)): ?>
                <tr><td colspan="6" class="text-center text-muted">No payment records found.</td></tr>
            <?php else: ?>
                <?php foreach ($payments as $i => $py): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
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