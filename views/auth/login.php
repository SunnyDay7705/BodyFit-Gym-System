<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="auth-wrapper">

    <div class="auth-brand">
        <span class="auth-brand-mark">B</span>
        <span>BodyFit <strong>Gym</strong></span>
    </div>
    <a href="<?= BASE_URL ?>landing.php" class="auth-back"><i class="fas fa-arrow-left"></i> Back to home</a>

    <section class="auth-hero">
        <h1>Welcome!</h1>
        <h2>To <span>BodyFit Gym</span></h2>
        <p>Your fitness journey starts here. Stay motivated, stay consistent, and become the best version of yourself</p>
    </section>

    <div class="auth-card">
        <h3>Login to your account</h3>

        <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i class="fas fa-triangle-exclamation"></i> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('auth/login') ?>" id="loginForm">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-icon-right">
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    <i class="fas fa-eye toggle-password" data-target="password"></i>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block" id="loginBtn">Login</button>
        </form>

        <p class="auth-footer-text">New member? Please contact the Admin to create your account</p>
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

// Loading state on submit  (↻ Logging in...)
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.classList.add('loading');
    btn.innerHTML = '<i class="fas fa-rotate fa-spin"></i> Logging in...';
    // disable after the form has been serialised so the POST still goes through
    setTimeout(function() { btn.disabled = true; }, 0);
});
</script>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>
