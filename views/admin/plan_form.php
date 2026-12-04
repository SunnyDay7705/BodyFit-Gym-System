<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="page-header">
    <h2><?= e($title ?? 'Plan Form') ?></h2>
    <a href="<?= url('admin/plans') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card form-card">
    <div class="card-body">
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Plan Name</label>
                    <input type="text" name="name" class="form-control" value="<?= e($plan['name'] ?? '') ?>" placeholder="e.g. Premium Monthly" required>
                </div>
                <div class="form-group">
                    <label>Price (₱)</label>
                    <input type="number" name="price" step="0.01" min="0" class="form-control" value="<?= e($plan['price'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Duration (Days)</label>
                    <input type="number" name="duration_days" min="1" class="form-control" value="<?= e($plan['duration_days'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <input type="text" name="description" class="form-control" value="<?= e($plan['description'] ?? '') ?>" placeholder="Short description">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-success"> Save Plan</button>
                <a href="<?= url('admin/plans') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>    