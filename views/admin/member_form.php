<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="page-header">
    <h2><?= e($title ?? 'Member Form') ?></h2>
    <a href="<?= url('admin/members') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-circle-exclamation"></i> <?= e($error) ?></div>
<?php endif; ?>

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
                    <label><?= !empty($member) ? 'New Password (leave blank to keep)' : 'Temporary Password' ?></label>
                    <input type="password" name="password" class="form-control" <?= empty($member) ? 'required' : '' ?>>
                    <?php if (empty($member)): ?>
                        <small class="text-muted">The member will be asked to set a new password on first login.</small>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active"    <?= ($member['status'] ?? '') === 'active'    ? 'selected' : '' ?>>Active</option>
                        <option value="suspended" <?= ($member['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                        <option value="expired"   <?= ($member['status'] ?? '') === 'expired'   ? 'selected' : '' ?>>Expired</option>
                    </select>
                </div>
            </div>
            <?php if (empty($member) && !empty($plans)): ?>
            <!-- Optional: add a membership right away -->
            <div class="membership-toggle">
                <label class="toggle-row">
                    <input type="checkbox" name="add_membership" id="addMembership" value="1">
                    <span><strong>Add membership now</strong> <small>– assign a plan and record the payment right away</small></span>
                </label>
            </div>

            <div id="membershipSection" class="membership-section" style="display:none;">
                <div class="form-row">
                    <div class="form-group">
                        <label>Select Plan</label>
                        <select name="plan_id" class="form-control" id="planSelect">
                            <option value="">-- Choose Plan --</option>
                            <?php foreach ($plans as $p): ?>
                                <option value="<?= $p['plan_id'] ?>"
                                    data-price="<?= $p['price'] ?>"
                                    data-days="<?= $p['duration_days'] ?>"
                                    data-desc="<?= e($p['description']) ?>">
                                    <?= e($p['name']) ?> — <?= formatMoney($p['price']) ?> / <?= $p['duration_days'] ?> days
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-control">
                            <option value="cash">Cash</option>
                            <option value="gcash">GCash</option>
                            <option value="card">Card</option>
                        </select>
                    </div>
                </div>

                <div id="planPreview" class="plan-preview" style="display:none;">
                    <h4><i class="fas fa-circle-info"></i> Plan Summary</h4>
                    <p><strong>Price:</strong> <span id="prevPrice">—</span></p>
                    <p><strong>Duration:</strong> <span id="prevDays">—</span> days</p>
                    <p><strong>Description:</strong> <span id="prevDesc">—</span></p>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-success"> Save Member</button>
                <a href="<?= url('admin/members') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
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

<script>
document.addEventListener("DOMContentLoaded", function() {

    const form        = document.querySelector("form");
    const addCheck    = document.getElementById('addMembership');
    const section     = document.getElementById('membershipSection');
    const planSelect  = document.getElementById('planSelect');
    const planPreview = document.getElementById('planPreview');

    if (addCheck) {
        addCheck.addEventListener('change', function() {
            section.style.display = this.checked ? 'block' : 'none';
            if (this.checked) { planSelect.setAttribute('required', 'required'); }
            else              { planSelect.removeAttribute('required'); }
        });

        planSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            if (this.value) {
                document.getElementById('prevPrice').textContent = selected.getAttribute('data-price');
                document.getElementById('prevDays').textContent  = selected.getAttribute('data-days');
                document.getElementById('prevDesc').textContent  = selected.getAttribute('data-desc');
                planPreview.style.display = 'block';
            } else {
                planPreview.style.display = 'none';
            }
        });
    }

    form.addEventListener("submit", function(e) {
        e.preventDefault();

        const withMembership = addCheck && addCheck.checked;

        if (typeof Swal === 'undefined') {
            if (confirm(withMembership ? 'Save member and assign membership?' : 'Save this member?')) { form.submit(); }
            return;
        }

        Swal.fire({
            title: withMembership ? 'Save Member & Membership?' : 'Save Member?',
            text: withMembership
                ? "This will save the member, assign the selected plan and record the payment."
                : "Do you want to save this member information?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Save',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

});
</script>