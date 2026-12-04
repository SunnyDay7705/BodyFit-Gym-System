<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="auth-wrapper">

    <div class="auth-brand">
        <span class="auth-brand-mark">B</span>
        <span>BodyFit <strong>Gym</strong></span>
    </div>
    <a href="<?= url('auth/logout') ?>" class="auth-back"><i class="fas fa-right-from-bracket"></i> Log out</a>

    <section class="auth-hero">
        <h1>One more step!</h1>
        <h2>Secure your <span>BodyFit</span> account</h2>
        <p>This is your first time logging in. For your security, please replace the temporary password from the Admin with a new one before you continue.</p>
    </section>

    <div class="auth-card">
        <h3>Set your new password</h3>

        <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i class="fas fa-triangle-exclamation"></i> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('auth/changePassword') ?>" id="changePwForm">
            <div class="form-group">
                <label for="new_password">New Password</label>
                <div class="input-icon-right">
                    <input type="password" id="new_password" name="new_password" class="form-control" placeholder="At least 8 characters" minlength="8" required autofocus>
                    <i class="fas fa-eye toggle-password" data-target="new_password"></i>
                </div>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <div class="input-icon-right">
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Repeat new password" minlength="8" required>
                    <i class="fas fa-eye toggle-password" data-target="confirm_password"></i>
                </div>
            </div>
            <small class="text-muted" id="pwHint" style="display:block;min-height:1.2em;margin-bottom:.4rem;"></small>
            <button type="submit" class="btn btn-primary btn-block">Save &amp; Continue</button>
        </form>

        <p class="auth-footer-text">You can change it again anytime in My Profile.</p>
    </div>
</div>

<script>
document.querySelectorAll('.toggle-password').forEach(function(icon) {
    icon.addEventListener('click', function() {
        const input = document.getElementById(this.getAttribute('data-target'));
        const show  = input.type === 'password';
        input.type = show ? 'text' : 'password';
        this.classList.toggle('fa-eye', !show);
        this.classList.toggle('fa-eye-slash', show);
    });
});

// Live match hint
(function() {
    const a = document.getElementById('new_password');
    const b = document.getElementById('confirm_password');
    const hint = document.getElementById('pwHint');
    function check() {
        if (!b.value) { hint.textContent = ''; return; }
        if (a.value === b.value) { hint.textContent = '✓ Passwords match'; hint.style.color = 'var(--success)'; }
        else { hint.textContent = 'Passwords do not match yet'; hint.style.color = 'var(--danger)'; }
    }
    a.addEventListener('input', check); b.addEventListener('input', check);
})();
</script>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>
