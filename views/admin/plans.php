<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="page-header">
    <h2>Plans</h2>
    <a href="<?= url('admin/addPlan') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Add Plan</a>
</div>

<div class="plans-grid">
<?php if (empty($plans)): ?>
    <p class="text-muted">No plans found. Add one to get started.</p>
<?php else: ?>
    <?php foreach ($plans as $p): ?>
    <div class="plan-card">
        <div class="plan-header">
            <h3><?= e($p['name']) ?></h3>
            <span class="plan-price"><?= formatMoney($p['price']) ?></span>
        </div>
        <div class="plan-body">
            <p class="plan-duration"><i class="fas fa-calendar-days"></i> <?= $p['duration_days'] ?> days</p>
            <p class="plan-desc"><?= e($p['description'] ?? '—') ?></p>
        </div>
        <div class="plan-actions">
            <a href="<?= url('admin/editPlan/' . $p['plan_id']) ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="<?= url('admin/deletePlan/' . $p['plan_id']) ?>" 
                class="btn btn-sm btn-danger deletePlanBtn"
                data-url="<?= url('admin/deletePlan/' . $p['plan_id']) ?>">
                Delete
            </a>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<?php if (!empty($flash)): ?>
<script>
Swal.fire({
    icon: '<?= $flash['type'] ?>',
    title: 'Notification',
    text: '<?= e($flash['message']) ?>'
});
</script>
<?php endif; ?>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {

    document.querySelectorAll('.deletePlanBtn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            const url = this.getAttribute('data-url');

            Swal.fire({
                title: 'Delete Plan?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f47c72',
                cancelButtonColor: '#4d2e7a',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });

});
</script>