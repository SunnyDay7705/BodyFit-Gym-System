
<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="auth-wrapper">

    <div class="auth-brand">
        <span class="auth-brand-mark">B</span>
        <span>BodyFit <strong>Gym</strong></span>
    </div>
    <a href="<?= url('auth/login') ?>" class="auth-back"><i class="fas fa-arrow-left"></i> Back to login</a>

    <section class="auth-hero">
        <h1>Join us!</h1>
        <h2>At <span>BodyFit Gym</span></h2>
        <p>Create your member account and start tracking your memberships, payments, and gym attendance.</p>
    </section>

    <div class="auth-card">
        <h3>Create a Member Account</h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="fas fa-triangle-exclamation"></i> <?= e($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><i class="fas fa-circle-check"></i> <?= e($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('auth/register') ?>">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Juan Dela Cruz" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-icon-right">
                    <input type="password" id="reg_password" name="password" class="form-control" placeholder="Min. 8 characters" required>
                    <i class="fas fa-eye toggle-password" data-target="reg_password"></i>
                </div>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>

        <p class="auth-footer-text">Already have an account? <a href="<?= url('auth/login') ?>">Login here</a></p>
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
</script>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>
