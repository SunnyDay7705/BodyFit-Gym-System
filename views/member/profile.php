<?php require_once ROOT . 'views/layouts/header.php'; ?>


<div class="card form-card">
    <div class="card-body">
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?= e($member['full_name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= e($member['email'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>New Password <small class="text-muted">(leave blank to keep current)</small></label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="••••••••">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            </div>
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
document.querySelector("form").addEventListener("submit", function(e) {
    e.preventDefault();

    Swal.fire({
        title: 'Save changes?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Save'
    }).then((result) => {
        if (result.isConfirmed) {
            e.target.submit();
        }
    });
});
</script>